<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\AccountType;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\TransactionType;
use App\Models\User;
use App\Services\PredictionService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class PredictionServiceTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_current_month_activity_is_projected_using_elapsed_days_without_history(): void
    {
        $this->travelTo(Carbon::parse('2026-11-15'));

        $user = User::factory()->create();
        $accountType = AccountType::create(['name' => 'Checking']);
        $account = Account::create([
            'user_id' => $user->id,
            'account_type_id' => $accountType->id,
            'name' => 'Main',
            'initial_balance' => 1_000_000,
            'current_balance' => 1_000_000,
            'is_active' => true,
        ]);
        $incomeType = TransactionType::firstOrCreate(['code' => 'income'], ['name' => 'Income']);
        $expenseType = TransactionType::firstOrCreate(['code' => 'expense'], ['name' => 'Expense']);
        $incomeCategory = Category::create(['user_id' => $user->id, 'name' => 'Salary', 'type' => 'income']);
        $expenseCategory = Category::create(['user_id' => $user->id, 'name' => 'Food', 'type' => 'expense']);

        Transaction::create([
            'user_id' => $user->id,
            'account_id' => $account->id,
            'category_id' => $incomeCategory->id,
            'transaction_type_id' => $incomeType->id,
            'amount' => 150_000,
            'date' => '2026-11-10',
        ]);
        Transaction::create([
            'user_id' => $user->id,
            'account_id' => $account->id,
            'category_id' => $expenseCategory->id,
            'transaction_type_id' => $expenseType->id,
            'amount' => 75_000,
            'date' => '2026-11-10',
        ]);

        $prediction = $this->actingAs($user)
            ->app
            ->make(PredictionService::class)
            ->predictEndOfMonth();

        $this->assertSame(300_000.0, (float) $prediction['predicted_income']);
        $this->assertSame(150_000.0, (float) $prediction['predicted_expense']);
    }
}
