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

class TransactionControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_owner_can_open_the_transaction_edit_form(): void
    {
        $user = User::factory()->create();
        $records = $this->createUserFinancialRecords($user);
        $transaction = $this->createExpenseTransaction($user, $records);

        $response = $this->actingAs($user)->get(route('transactions.edit', $transaction));

        $response->assertOk()
            ->assertViewIs('transactions.edit')
            ->assertViewHas('transaction', $transaction);
    }

    public function test_another_user_cannot_open_the_transaction_edit_form(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $records = $this->createUserFinancialRecords($owner);
        $transaction = $this->createExpenseTransaction($owner, $records);

        $response = $this->actingAs($otherUser)->get(route('transactions.edit', $transaction));

        $response->assertNotFound();
    }

    public function test_owner_can_update_transaction_and_account_balance(): void
    {
        $user = User::factory()->create();
        $records = $this->createUserFinancialRecords($user);
        $transaction = $this->createExpenseTransaction($user, $records);

        $response = $this->actingAs($user)->put(route('transactions.update', $transaction), [
            'account_id' => $records['account']->id,
            'transaction_type_id' => $records['incomeType']->id,
            'category_id' => $records['incomeCategory']->id,
            'amount' => 250,
            'date' => '2026-11-29',
            'description' => 'Updated transaction',
        ]);

        $response->assertRedirect(route('transactions.index'))
            ->assertSessionHas('success', 'Transaksi berhasil diperbarui.');
        $this->assertDatabaseHas('transactions', [
            'id' => $transaction->id,
            'transaction_type_id' => $records['incomeType']->id,
            'amount' => '250.00',
            'description' => 'Updated transaction',
        ]);
        $this->assertSame('1250.00', $records['account']->fresh()->current_balance);
    }

    public function test_update_rejects_another_users_account_category_and_unsupported_type(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $records = $this->createUserFinancialRecords($user);
        $transaction = $this->createExpenseTransaction($user, $records);
        $otherRecords = $this->createUserFinancialRecords($otherUser);
        $unsupportedType = TransactionType::create(['name' => 'Transfer', 'code' => 'transfer']);

        $response = $this->actingAs($user)->put(route('transactions.update', $transaction), [
            'account_id' => $otherRecords['account']->id,
            'transaction_type_id' => $unsupportedType->id,
            'category_id' => $otherRecords['expenseCategory']->id,
            'amount' => 250,
            'date' => '2026-11-29',
            'description' => 'Updated transaction',
        ]);

        $response->assertInvalid(['account_id', 'transaction_type_id', 'category_id']);
        $this->assertSame('900.00', $records['account']->fresh()->current_balance);
        $this->assertSame('100.00', $transaction->fresh()->amount);
    }

    public function test_another_user_cannot_update_the_transaction(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $records = $this->createUserFinancialRecords($owner);
        $transaction = $this->createExpenseTransaction($owner, $records);

        $response = $this->actingAs($otherUser)->put(route('transactions.update', $transaction), [
            'account_id' => $records['account']->id,
            'transaction_type_id' => $records['incomeType']->id,
            'category_id' => $records['incomeCategory']->id,
            'amount' => 250,
            'date' => '2026-11-29',
        ]);

        $response->assertNotFound();
        $this->assertSame('900.00', $records['account']->fresh()->current_balance);
        $this->assertSame('100.00', $transaction->fresh()->amount);
    }

    public function test_update_does_not_allow_an_expense_above_the_available_balance(): void
    {
        $user = User::factory()->create();
        $records = $this->createUserFinancialRecords($user);
        $transaction = $this->createExpenseTransaction($user, $records);

        $response = $this->actingAs($user)->put(route('transactions.update', $transaction), [
            'account_id' => $records['account']->id,
            'transaction_type_id' => $records['expenseType']->id,
            'category_id' => $records['expenseCategory']->id,
            'amount' => 1001,
            'date' => '2026-11-29',
        ]);

        $response->assertSessionHas('error', 'Saldo rekening tidak mencukupi untuk pengeluaran ini.');
        $this->assertSame('900.00', $records['account']->fresh()->current_balance);
        $this->assertSame('100.00', $transaction->fresh()->amount);
    }

    public function test_owner_can_delete_transaction_and_restore_expense_balance(): void
    {
        $user = User::factory()->create();
        $records = $this->createUserFinancialRecords($user);
        $transaction = $this->createExpenseTransaction($user, $records);

        $response = $this->actingAs($user)->delete(route('transactions.destroy', $transaction));

        $response->assertRedirect(route('transactions.index'))
            ->assertSessionHas('success', 'Transaksi dihapus dan saldo dikembalikan.');
        $this->assertSoftDeleted($transaction);
        $this->assertSame('1000.00', $records['account']->fresh()->current_balance);
    }

    public function test_another_user_cannot_delete_the_transaction(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $records = $this->createUserFinancialRecords($owner);
        $transaction = $this->createExpenseTransaction($owner, $records);

        $response = $this->actingAs($otherUser)->delete(route('transactions.destroy', $transaction));

        $response->assertNotFound();
        $this->assertSame('900.00', $records['account']->fresh()->current_balance);
        $this->assertDatabaseHas('transactions', [
            'id' => $transaction->id,
            'deleted_at' => null,
        ]);
    }

    /**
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
            'current_balance' => 900,
            'is_active' => true,
        ]);
        $incomeType = TransactionType::firstOrCreate(['code' => 'income'], ['name' => 'Income']);
        $expenseType = TransactionType::firstOrCreate(['code' => 'expense'], ['name' => 'Expense']);
        $incomeCategory = Category::create(['user_id' => $user->id, 'name' => 'Salary', 'type' => 'income']);
        $expenseCategory = Category::create(['user_id' => $user->id, 'name' => 'Food', 'type' => 'expense']);

        return compact('account', 'incomeType', 'expenseType', 'incomeCategory', 'expenseCategory');
    }

    /**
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
            'date' => '2026-11-29',
            'description' => 'Original transaction',
        ]);
    }
}
