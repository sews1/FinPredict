<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\AccountType;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\TransactionType;
use App\Models\User;
use App\Services\FinancialInsightsService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class FinancialInsightsServiceTest extends TestCase
{
    use LazilyRefreshDatabase;

    private User $user;

    private Account $account;

    private TransactionType $incomeType;

    private TransactionType $expenseType;

    private Category $incomeCategory;

    private Category $expenseCategory;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        $accountType = AccountType::create(['name' => 'Checking']);
        $this->account = Account::create([
            'user_id' => $this->user->id,
            'account_type_id' => $accountType->id,
            'name' => 'Main',
            'initial_balance' => 10_000_000,
            'current_balance' => 10_000_000,
            'is_active' => true,
        ]);
        $this->incomeType = TransactionType::firstOrCreate(['code' => 'income'], ['name' => 'Income']);
        $this->expenseType = TransactionType::firstOrCreate(['code' => 'expense'], ['name' => 'Expense']);
        $this->incomeCategory = Category::create(['user_id' => $this->user->id, 'name' => 'Gaji',    'type' => 'income']);
        $this->expenseCategory = Category::create(['user_id' => $this->user->id, 'name' => 'Makanan', 'type' => 'expense']);

        $this->actingAs($this->user);
    }

    // -------------------------------------------------------------------------
    // Deteksi kenaikan pengeluaran ≥ 20 %
    // -------------------------------------------------------------------------
    public function test_detects_spending_increase_of_20_percent_or_more(): void
    {
        $this->travelTo(Carbon::parse('2026-11-15'));

        // Bulan lalu: Rp 1.000.000
        $this->createExpense(1_000_000, '2026-10-10');

        // Bulan ini: Rp 1.500.000 (+50 %)
        $this->createExpense(1_500_000, '2026-11-10');

        $insights = $this->app->make(FinancialInsightsService::class)->generate();

        $this->assertTrue(
            $insights->contains(fn ($i) => str_contains($i['title'], 'naik') || str_contains($i['title'], '%')),
            'Harus ada insight kenaikan pengeluaran'
        );
    }

    // -------------------------------------------------------------------------
    // Tidak ada insight kenaikan jika perubahan < 20 %
    // -------------------------------------------------------------------------
    public function test_no_increase_insight_when_change_is_below_threshold(): void
    {
        $this->travelTo(Carbon::parse('2026-11-15'));

        $this->createExpense(1_000_000, '2026-10-10');
        $this->createExpense(1_100_000, '2026-11-10'); // +10 % — di bawah threshold

        $insights = $this->app->make(FinancialInsightsService::class)->generate();

        $this->assertFalse(
            $insights->contains(fn ($i) => $i['icon'] === 'trending-up' && $i['type'] !== 'success'),
            'Tidak boleh ada insight kenaikan untuk perubahan kecil'
        );
    }

    // -------------------------------------------------------------------------
    // Deteksi kategori pengeluaran terbesar
    // -------------------------------------------------------------------------
    public function test_detects_top_expense_category(): void
    {
        $this->travelTo(Carbon::parse('2026-11-15'));

        $this->createExpense(500_000, '2026-11-05');  // Makanan
        $this->createExpense(200_000, '2026-11-06');  // Makanan

        $insights = $this->app->make(FinancialInsightsService::class)->generate();

        $this->assertTrue(
            $insights->contains(fn ($i) => str_contains($i['title'], 'Makanan')),
            'Harus ada insight untuk kategori terbesar'
        );
    }

    // -------------------------------------------------------------------------
    // Deteksi overspending: expense > income
    // -------------------------------------------------------------------------
    public function test_detects_overspending_when_expense_exceeds_income(): void
    {
        $this->travelTo(Carbon::parse('2026-11-15'));

        $this->createIncome(2_000_000, '2026-11-01');
        $this->createExpense(2_500_000, '2026-11-10'); // 125 %

        $insights = $this->app->make(FinancialInsightsService::class)->generate();

        $this->assertTrue(
            $insights->contains(fn ($i) => $i['type'] === 'danger' && str_contains($i['title'], 'melebihi')),
            'Harus ada insight danger ketika pengeluaran melebihi pemasukan'
        );
    }

    // -------------------------------------------------------------------------
    // Tidak ada insight overspending ketika expense masih aman (< 90 %)
    // -------------------------------------------------------------------------
    public function test_no_overspending_insight_when_expense_is_safe(): void
    {
        $this->travelTo(Carbon::parse('2026-11-15'));

        $this->createIncome(5_000_000, '2026-11-01');
        $this->createExpense(2_000_000, '2026-11-10'); // 40 %

        $insights = $this->app->make(FinancialInsightsService::class)->generate();

        $this->assertFalse(
            $insights->contains(fn ($i) => str_contains($i['icon'], 'exclamation')),
            'Tidak boleh ada insight overspending ketika pengeluaran masih aman'
        );
    }

    // -------------------------------------------------------------------------
    // Deteksi risiko kekurangan saldo
    // -------------------------------------------------------------------------
    public function test_detects_low_balance_risk(): void
    {
        $this->travelTo(Carbon::parse('2026-11-15'));

        // Saldo tipis: 100.000
        $this->account->update(['current_balance' => 100_000]);

        // Pengeluaran harian tinggi: 500.000 / 15 hari = 33.333/hari
        // Sisa 15 hari × 33.333 = ~500.000 >> saldo
        $this->createExpense(500_000, '2026-11-10');

        $insights = $this->app->make(FinancialInsightsService::class)->generate();

        $this->assertTrue(
            $insights->contains(fn ($i) => $i['icon'] === 'shield-exclamation'),
            'Harus ada insight shield-exclamation ketika saldo berisiko rendah'
        );
    }

    // -------------------------------------------------------------------------
    // Dashboard view harus menyertakan variabel financialInsights
    // -------------------------------------------------------------------------
    public function test_dashboard_passes_financial_insights_to_view(): void
    {
        $this->travelTo(Carbon::parse('2026-11-15'));

        $response = $this->actingAs($this->user)->get(route('dashboard'));

        $response->assertOk()->assertViewHas('financialInsights');
    }

    // -------------------------------------------------------------------------
    // Halaman insights dapat diakses dan menampilkan semua insight
    // -------------------------------------------------------------------------
    public function test_insights_page_displays_detected_insights(): void
    {
        $this->travelTo(Carbon::parse('2026-11-15'));

        // Memicu beberapa insight sekaligus
        $this->account->update(['current_balance' => 50_000]);
        $this->createIncome(2_000_000, '2026-11-01');
        $this->createExpense(1_000_000, '2026-10-05'); // bulan lalu
        $this->createExpense(2_500_000, '2026-11-10'); // +150% & overspending

        $response = $this->actingAs($this->user)->get(route('insights.index'));

        $response->assertOk()
            ->assertViewIs('insights.index')
            ->assertViewHas('insights')
            ->assertSee('Smart Financial Insights')
            ->assertSee('Perlu Perhatian Segera');
    }

    // -------------------------------------------------------------------------
    // Halaman insights menampilkan kondisi sehat saat tidak ada insight
    // -------------------------------------------------------------------------
    public function test_insights_page_shows_healthy_state_when_no_insights(): void
    {
        $this->travelTo(Carbon::parse('2026-11-15'));

        $response = $this->actingAs($this->user)->get(route('insights.index'));

        $response->assertOk()
            ->assertSee('Kondisi keuangan Anda sehat');
    }

    // -------------------------------------------------------------------------
    // Insight card menyertakan progress bar detail
    // -------------------------------------------------------------------------
    public function test_insight_includes_progress_bar_detail(): void
    {
        $this->travelTo(Carbon::parse('2026-11-15'));

        $this->createIncome(5_000_000, '2026-11-01');
        $this->createExpense(4_800_000, '2026-11-10'); // 96% rasio

        $insights = $this->app->make(FinancialInsightsService::class)->generate();

        $overspending = $insights->first(fn ($i) => $i['icon'] === 'exclamation-triangle');

        $this->assertNotNull($overspending);
        $this->assertArrayHasKey('detail', $overspending);
        $this->assertEquals('Rasio pengeluaran terhadap pemasukan', $overspending['detail']['label']);
        $this->assertEquals(96.0, (float) $overspending['detail']['display']);
        $this->assertEquals(96, $overspending['detail']['percent']);
    }

    // -------------------------------------------------------------------------
    // Deteksi laju pengeluaran lebih cepat dari kebiasaan (pacing)
    // -------------------------------------------------------------------------
    public function test_detects_expense_pacing_when_burning_faster_than_usual(): void
    {
        $this->travelTo(Carbon::parse('2026-11-15'));

        // Kebiasaan 3 bulan: Rp 600.000/bulan
        $this->createExpense(600_000, '2026-08-05');
        $this->createExpense(600_000, '2026-09-05');
        $this->createExpense(600_000, '2026-10-05');

        // Hari ke-15 seharusnya terpakai ~Rp 300.000, actual Rp 500.000 (167%)
        $this->createExpense(500_000, '2026-11-10');

        $insights = $this->app->make(FinancialInsightsService::class)->generate();

        $pacing = $insights->first(fn ($i) => $i['icon'] === 'fire');

        $this->assertNotNull($pacing, 'Harus ada insight pacing ketika laju pengeluaran lebih cepat');
        $this->assertSame('warning', $pacing['type']);
        $this->assertStringContainsString('166', $pacing['detail']['display']);
    }

    // -------------------------------------------------------------------------
    // Deteksi rasio tabungan positif (savings rate)
    // -------------------------------------------------------------------------
    public function test_detects_positive_savings_rate(): void
    {
        $this->travelTo(Carbon::parse('2026-11-20'));

        $this->createIncome(5_000_000, '2026-11-01');
        $this->createExpense(2_000_000, '2026-11-10'); // 40% disimpan

        $insights = $this->app->make(FinancialInsightsService::class)->generate();

        $savings = $insights->first(fn ($i) => $i['icon'] === 'savings');

        $this->assertNotNull($savings, 'Harus ada insight savings rate saat menyimpan >= 20%');
        $this->assertSame('success', $savings['type']);
        $this->assertStringContainsString('60', $savings['detail']['display']);
    }

    // -------------------------------------------------------------------------
    // Skor kesehatan: 100 saat bersih, menurun saat ada masalah
    // -------------------------------------------------------------------------
    public function test_health_score_is_100_without_insights(): void
    {
        $this->travelTo(Carbon::parse('2026-11-15'));

        $service = $this->app->make(FinancialInsightsService::class);

        $this->assertCount(0, $service->generate());
        $this->assertSame(100, $service->healthScore());
    }

    public function test_health_score_drops_when_danger_detected(): void
    {
        $this->travelTo(Carbon::parse('2026-11-15'));

        $this->createIncome(2_000_000, '2026-11-01');
        $this->createExpense(2_500_000, '2026-11-10'); // overspending danger

        $service = $this->app->make(FinancialInsightsService::class);

        $this->assertTrue($service->generate()->contains(fn ($i) => $i['type'] === 'danger'));
        $this->assertLessThan(100, $service->healthScore());
        $this->assertGreaterThanOrEqual(0, $service->healthScore());
    }

    // -------------------------------------------------------------------------
    // Cache otomatis ter-flush saat transaksi baru dibuat (observer)
    // -------------------------------------------------------------------------
    public function test_insights_cache_is_flushed_when_transaction_created(): void
    {
        $this->travelTo(Carbon::parse('2026-11-15'));

        $service = $this->app->make(FinancialInsightsService::class);

        // Kondisi awal: tidak ada insight, tersimpan di cache.
        $this->assertCount(0, $service->generate());

        // Catat transaksi problematik — observer harus flush cache.
        $this->createIncome(2_000_000, '2026-11-01');
        $this->createExpense(2_500_000, '2026-11-10');

        $insights = $service->generate();

        $this->assertTrue(
            $insights->contains(fn ($i) => $i['type'] === 'danger'),
            'Insight setelah transaksi baru harus langsung terlihat tanpa menunggu TTL'
        );
    }

    public function test_insights_cache_is_flushed_when_account_is_created(): void
    {
        $this->travelTo(Carbon::parse('2026-11-15'));

        $this->account->delete();
        $this->createExpense(500_000, '2026-11-10');
        $service = $this->app->make(FinancialInsightsService::class);

        $this->assertTrue($service->generate()->contains(fn ($i) => $i['icon'] === 'shield-exclamation'));

        Account::create([
            'user_id' => $this->user->id,
            'account_type_id' => $this->account->account_type_id,
            'name' => 'New account',
            'initial_balance' => 10_000_000,
            'current_balance' => 10_000_000,
            'is_active' => true,
        ]);

        $this->assertFalse(
            $service->generate()->contains(fn ($i) => $i['icon'] === 'shield-exclamation'),
            'Insight risiko saldo harus diperbarui setelah rekening baru ditambahkan'
        );
    }

    public function test_insights_cache_is_flushed_when_account_is_deleted(): void
    {
        $this->travelTo(Carbon::parse('2026-11-15'));
        $this->createExpense(500_000, '2026-11-10');
        $service = $this->app->make(FinancialInsightsService::class);

        $this->assertFalse($service->generate()->contains(fn ($i) => $i['icon'] === 'shield-exclamation'));

        $this->account->delete();

        $this->assertTrue(
            $service->generate()->contains(fn ($i) => $i['icon'] === 'shield-exclamation'),
            'Insight risiko saldo harus diperbarui setelah rekening dihapus'
        );
    }

    // -------------------------------------------------------------------------
    // Helper
    // -------------------------------------------------------------------------
    private function createExpense(int $amount, string $date): Transaction
    {
        return Transaction::create([
            'user_id' => $this->user->id,
            'account_id' => $this->account->id,
            'category_id' => $this->expenseCategory->id,
            'transaction_type_id' => $this->expenseType->id,
            'amount' => $amount,
            'date' => $date,
        ]);
    }

    private function createIncome(int $amount, string $date): Transaction
    {
        return Transaction::create([
            'user_id' => $this->user->id,
            'account_id' => $this->account->id,
            'category_id' => $this->incomeCategory->id,
            'transaction_type_id' => $this->incomeType->id,
            'amount' => $amount,
            'date' => $date,
        ]);
    }
}
