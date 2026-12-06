<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\AccountType;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\TransactionType;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

/**
 * Bug condition exploration tests.
 *
 * These tests are EXPECTED TO FAIL on unfixed code. A failing test here
 * is a SUCCESS — it confirms the bug exists. Each test exercises one of
 * the four HTTP requests identified in the bugfix spec as bug conditions.
 *
 * @see .kiro/specs/wrong-type-hint-eager-load-callback/bugfix.md
 */
class BugConditionExplorationTest extends TestCase
{
    use LazilyRefreshDatabase;

    // ---------------------------------------------------------------------------
    // Shared helpers
    // ---------------------------------------------------------------------------

    /**
     * Create the minimum financial records needed to exercise the transaction
     * code paths: one account type, one account, income + expense types, and
     * one category of each type.
     *
     * @return array{
     *     account: Account,
     *     incomeType: TransactionType,
     *     expenseType: TransactionType,
     *     incomeCategory: Category,
     *     expenseCategory: Category
     * }
     */
    private function createUserFinancialRecords(User $user): array
    {
        $accountType = AccountType::create(['name' => 'Checking']);
        $account = Account::create([
            'user_id' => $user->id,
            'account_type_id' => $accountType->id,
            'name' => 'Main account',
            'initial_balance' => 1000,
            'current_balance' => 1000,
            'is_active' => true,
        ]);
        $incomeType = TransactionType::firstOrCreate(['code' => 'income'], ['name' => 'Income']);
        $expenseType = TransactionType::firstOrCreate(['code' => 'expense'], ['name' => 'Expense']);
        $incomeCategory = Category::create(['user_id' => $user->id, 'name' => 'Salary', 'type' => 'income']);
        $expenseCategory = Category::create(['user_id' => $user->id, 'name' => 'Food', 'type' => 'expense']);

        return compact('account', 'incomeType', 'expenseType', 'incomeCategory', 'expenseCategory');
    }

    /**
     * Create a single expense transaction tied to the given user and records.
     *
     * @param array{
     *     account: Account,
     *     incomeType: TransactionType,
     *     expenseType: TransactionType,
     *     incomeCategory: Category,
     *     expenseCategory: Category
     * } $records
     */
    private function createExpenseTransaction(User $user, array $records): Transaction
    {
        return Transaction::create([
            'user_id' => $user->id,
            'account_id' => $records['account']->id,
            'category_id' => $records['expenseCategory']->id,
            'transaction_type_id' => $records['expenseType']->id,
            'amount' => 100,
            'date' => '2026-11-01',
            'description' => 'Exploration test transaction',
        ]);
    }

    // ---------------------------------------------------------------------------
    // Bug condition 1 — GET /reports
    // ---------------------------------------------------------------------------

    /**
     * GET /reports should return HTTP 200.
     *
     * BUG: ReportController::index() eager-loads the `category` relation with
     * a closure type-hinted as BelongsTo, but Laravel passes an Eloquent\Builder.
     * PHP throws a TypeError → HTTP 500.
     *
     * This test is EXPECTED TO FAIL on unfixed code (confirms the bug exists).
     */
    public function test_get_reports_returns_200(): void
    {
        $user = User::factory()->create();
        $records = $this->createUserFinancialRecords($user);
        $this->createExpenseTransaction($user, $records);

        $response = $this->actingAs($user)->get(route('reports.index'));

        $response->assertStatus(200);
    }

    // ---------------------------------------------------------------------------
    // Bug condition 2 — GET /reports/pdf (export PDF)
    // ---------------------------------------------------------------------------

    /**
     * GET /reports/pdf (PDF export) should return HTTP 200.
     *
     * BUG: ReportController::exportPdf() contains the identical wrong BelongsTo
     * type hint in its eager-load closure, causing the same TypeError → HTTP 500.
     *
     * This test is EXPECTED TO FAIL on unfixed code (confirms the bug exists).
     */
    public function test_get_reports_export_pdf_returns_200(): void
    {
        $user = User::factory()->create();
        $records = $this->createUserFinancialRecords($user);
        $this->createExpenseTransaction($user, $records);

        $response = $this->actingAs($user)->get(route('reports.pdf'));

        $response->assertStatus(200);
    }

    // ---------------------------------------------------------------------------
    // Bug condition 3 — GET /transactions
    // ---------------------------------------------------------------------------

    /**
     * GET /transactions should return HTTP 200.
     *
     * BUG: TransactionController::index() eager-loads the `category` relation
     * with a closure type-hinted as BelongsTo, but Laravel passes an
     * Eloquent\Builder. PHP throws a TypeError → HTTP 500.
     *
     * This test is EXPECTED TO FAIL on unfixed code (confirms the bug exists).
     */
    public function test_get_transactions_returns_200(): void
    {
        $user = User::factory()->create();
        $records = $this->createUserFinancialRecords($user);
        $this->createExpenseTransaction($user, $records);

        $response = $this->actingAs($user)->get(route('transactions.index'));

        $response->assertStatus(200);
    }

    // ---------------------------------------------------------------------------
    // Bug condition 4 — PUT /transactions/{id}
    // ---------------------------------------------------------------------------

    /**
     * PUT /transactions/{id} should redirect (HTTP 302) on a valid update.
     *
     * BUG: The nested typed arrow function at line 138 of TransactionController
     * (`fn (Builder $query) => ... fn (Builder $query) => ...`) causes a parse /
     * syntax error on the production PHP build, preventing the method from
     * running at all → HTTP 500.
     *
     * This test is EXPECTED TO FAIL on unfixed code (confirms the bug exists).
     */
    public function test_put_transactions_update_returns_redirect(): void
    {
        $user = User::factory()->create();
        $records = $this->createUserFinancialRecords($user);
        $transaction = $this->createExpenseTransaction($user, $records);

        $response = $this->actingAs($user)->put(route('transactions.update', $transaction), [
            'account_id' => $records['account']->id,
            'transaction_type_id' => $records['expenseType']->id,
            'category_id' => $records['expenseCategory']->id,
            'amount' => 200,
            'date' => '2026-11-15',
            'description' => 'Updated via exploration test',
        ]);

        $response->assertRedirect(route('transactions.index'));
    }
}
