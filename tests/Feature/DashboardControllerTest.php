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

class DashboardControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_dashboard_shows_current_month_transaction_counts_and_amounts_by_category(): void
    {
        $this->travelTo(Carbon::parse('2026-11-15 12:00:00'));

        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $account = $this->createAccount($user);
        $otherAccount = $this->createAccount($otherUser);
        $incomeType = TransactionType::firstOrCreate(['code' => 'income'], ['name' => 'Income']);
        $expenseType = TransactionType::firstOrCreate(['code' => 'expense'], ['name' => 'Expense']);
        $salary = Category::create(['user_id' => $user->id, 'name' => 'Gaji', 'type' => 'income']);
        $food = Category::create(['user_id' => $user->id, 'name' => 'Makanan', 'type' => 'expense']);
        $oldCategory = Category::create(['user_id' => $user->id, 'name' => 'Bulan lalu', 'type' => 'income']);
        $otherCategory = Category::create(['user_id' => $otherUser->id, 'name' => 'Rahasia', 'type' => 'income']);

        $this->createTransaction($user, $account, $salary, $incomeType, 1000, '2026-11-03');
        $this->createTransaction($user, $account, $salary, $incomeType, 500, '2026-11-12');
        $this->createTransaction($user, $account, $food, $expenseType, 250, '2026-11-14');
        $this->createTransaction($user, $account, $oldCategory, $incomeType, 900, '2026-10-29');
        $this->createTransaction($otherUser, $otherAccount, $otherCategory, $incomeType, 8000, '2026-11-10');
        $this->createTransaction($user, $account, $otherCategory, $incomeType, 75, '2026-11-13');

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk()
            ->assertViewIs('dashboard')
            ->assertViewHas('incomeCategoryStats', fn ($stats): bool => $stats->count() === 2
                && $stats->contains(fn (Transaction $stat): bool => $stat->category?->name === 'Gaji'
                    && (int) $stat->transaction_count === 2
                    && (float) $stat->total_amount === 1500.0)
                && $stats->contains(fn (Transaction $stat): bool => $stat->category === null
                    && (int) $stat->transaction_count === 1
                    && (float) $stat->total_amount === 75.0))
            ->assertViewHas('expenseCategoryStats', fn ($stats): bool => $stats->count() === 1
                && $stats->first()->category->name === 'Makanan'
                && (int) $stats->first()->transaction_count === 1
                && (float) $stats->first()->total_amount === 250.0)
            ->assertSee('Rp 1.500')
            ->assertSee('Rp 250')
            ->assertSee('Rp 75')
            ->assertSee('Tanpa kategori')
            ->assertDontSee('Rahasia')
            ->assertDontSee('Bulan lalu');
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
