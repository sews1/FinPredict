<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\AccountType;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\TransactionType;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class ReportControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_report_shows_category_statistics_for_the_selected_period_and_user(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $account = $this->createAccount($user);
        $otherAccount = $this->createAccount($otherUser);
        $incomeType = TransactionType::firstOrCreate(['code' => 'income'], ['name' => 'Income']);
        $expenseType = TransactionType::firstOrCreate(['code' => 'expense'], ['name' => 'Expense']);
        $salary = Category::create(['user_id' => $user->id, 'name' => 'Gaji', 'type' => 'income']);
        $food = Category::create(['user_id' => $user->id, 'name' => 'Makanan', 'type' => 'expense']);
        $oldCategory = Category::create(['user_id' => $user->id, 'name' => 'Di luar periode', 'type' => 'income']);
        $otherCategory = Category::create(['user_id' => $otherUser->id, 'name' => 'Milik pengguna lain', 'type' => 'income']);

        $this->createTransaction($user, $account, $salary, $incomeType, 3000, '2026-11-05');
        $this->createTransaction($user, $account, $salary, $incomeType, 1000, '2026-11-12');
        $this->createTransaction($user, $account, $food, $expenseType, 700, '2026-11-10');
        $this->createTransaction($user, $account, $oldCategory, $incomeType, 900, '2026-10-31');
        $this->createTransaction($otherUser, $otherAccount, $otherCategory, $incomeType, 8000, '2026-11-08');
        $this->createTransaction($user, $account, $otherCategory, $incomeType, 125, '2026-11-15');
        $salary->delete();

        $response = $this->actingAs($user)->get(route('reports.index', [
            'start_date' => '2026-11-01',
            'end_date' => '2026-11-30',
        ]));

        $response->assertOk()
            ->assertViewIs('reports.index')
            ->assertViewHas('categoryStats', fn ($stats): bool => $stats->count() === 3
                && $stats->contains(fn (Transaction $stat): bool => $stat->category->name === 'Gaji'
                    && (int) $stat->transaction_count === 2
                    && (float) $stat->total_amount === 4000.0)
                && $stats->contains(fn (Transaction $stat): bool => $stat->category->name === 'Makanan'
                    && (int) $stat->transaction_count === 1
                    && (float) $stat->total_amount === 700.0)
                && $stats->contains(fn (Transaction $stat): bool => $stat->category === null
                    && (int) $stat->transaction_count === 1
                    && (float) $stat->total_amount === 125.0))
            ->assertSee('Rp 4.000')
            ->assertSee('Rp 700')
            ->assertSee('Rp 125')
            ->assertSee('Tanpa kategori')
            ->assertSee('Gaji')
            ->assertDontSee('Milik pengguna lain')
            ->assertDontSee('Di luar periode');
    }

    public function test_pdf_export_renders_category_statistics_for_the_selected_period(): void
    {
        $user = User::factory()->create();
        $account = $this->createAccount($user);
        $incomeType = TransactionType::firstOrCreate(['code' => 'income'], ['name' => 'Income']);
        $salary = Category::create(['user_id' => $user->id, 'name' => 'Gaji', 'type' => 'income']);
        $this->createTransaction($user, $account, $salary, $incomeType, 2500, '2026-11-05');

        $response = $this->actingAs($user)->get(route('reports.pdf', [
            'start_date' => '2026-11-01',
            'end_date' => '2026-11-30',
        ]));

        $response->assertDownload('Laporan_Keuangan_2026-11-01_sd_2026-11-30.pdf');
    }

    public function test_pdf_export_defaults_to_the_current_month_when_dates_are_missing(): void
    {
        $this->travelTo(Carbon::parse('2026-11-15 12:00:00'));
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('reports.pdf'));

        $response->assertDownload('Laporan_Keuangan_2026-11-01_sd_2026-11-30.pdf');
    }

    public function test_report_rejects_an_end_date_before_the_start_date(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('reports.index', [
            'start_date' => '2026-11-30',
            'end_date' => '2026-11-01',
        ]));

        $response->assertSessionHasErrors('end_date');
    }

    private function createAccount(User $user): Account
    {
        $accountType = AccountType::create(['name' => 'Checking']);

        return Account::create([
            'user_id' => $user->id,
            'account_type_id' => $accountType->id,
            'name' => 'Main account',
            'initial_balance' => 10000,
            'current_balance' => 10000,
            'is_active' => true,
        ]);
    }

    private function createTransaction(
        User $user,
        Account $account,
        Category $category,
        TransactionType $type,
        int $amount,
        string $date,
    ): Transaction {
        return Transaction::create([
            'user_id' => $user->id,
            'account_id' => $account->id,
            'category_id' => $category->id,
            'transaction_type_id' => $type->id,
            'amount' => $amount,
            'date' => $date,
        ]);
    }
}
