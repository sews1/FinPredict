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

class AccountControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_owner_can_open_the_account_edit_form(): void
    {
        $user = User::factory()->create();
        $account = $this->createAccount($user);

        $response = $this->actingAs($user)->get(route('accounts.edit', $account));

        $response->assertOk()
            ->assertViewIs('accounts.edit')
            ->assertViewHas('account', $account);
    }

    public function test_another_user_cannot_open_the_account_edit_form(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $account = $this->createAccount($owner);

        $response = $this->actingAs($otherUser)->get(route('accounts.edit', $account));

        $response->assertNotFound();
    }

    public function test_owner_can_update_account_details_without_changing_its_balance(): void
    {
        $user = User::factory()->create();
        $account = $this->createAccount($user);
        $newType = AccountType::create(['name' => 'Savings']);

        $response = $this->actingAs($user)->put(route('accounts.update', $account), [
            'name' => 'Updated account',
            'account_type_id' => $newType->id,
            'bank_name' => 'Updated Bank',
        ]);

        $response->assertRedirect(route('accounts.index'))
            ->assertSessionHas('success', 'Rekening berhasil diperbarui.');
        $this->assertDatabaseHas('accounts', [
            'id' => $account->id,
            'name' => 'Updated account',
            'account_type_id' => $newType->id,
            'bank_name' => 'Updated Bank',
        ]);
        $this->assertSame('1250.00', $account->fresh()->current_balance);
    }

    public function test_another_user_cannot_update_an_account(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $account = $this->createAccount($owner);

        $response = $this->actingAs($otherUser)->put(route('accounts.update', $account), [
            'name' => 'Changed by another user',
            'account_type_id' => $account->account_type_id,
            'bank_name' => 'Other Bank',
        ]);

        $response->assertNotFound();
        $this->assertSame('Main account', $account->fresh()->name);
    }

    public function test_owner_can_soft_delete_account_without_breaking_transaction_history(): void
    {
        $user = User::factory()->create();
        $account = $this->createAccount($user);
        $transactionType = TransactionType::firstOrCreate(['code' => 'income'], ['name' => 'Income']);
        $category = Category::create(['user_id' => $user->id, 'name' => 'Salary', 'type' => 'income']);
        $transaction = Transaction::create([
            'user_id' => $user->id,
            'account_id' => $account->id,
            'category_id' => $category->id,
            'transaction_type_id' => $transactionType->id,
            'amount' => 100,
            'date' => '2026-11-29',
            'description' => 'Salary',
        ]);

        $response = $this->actingAs($user)->delete(route('accounts.destroy', $account));

        $response->assertRedirect(route('accounts.index'))
            ->assertSessionHas('success', 'Rekening berhasil dihapus.');
        $this->assertSoftDeleted($account);
        $this->assertSame($account->id, $transaction->fresh()->account->id);
    }

    public function test_another_user_cannot_delete_an_account(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $account = $this->createAccount($owner);

        $response = $this->actingAs($otherUser)->delete(route('accounts.destroy', $account));

        $response->assertNotFound();
        $this->assertDatabaseHas('accounts', [
            'id' => $account->id,
            'deleted_at' => null,
        ]);
    }

    private function createAccount(User $user): Account
    {
        $accountType = AccountType::create(['name' => 'Checking']);

        return Account::create([
            'user_id' => $user->id,
            'account_type_id' => $accountType->id,
            'name' => 'Main account',
            'initial_balance' => 1000,
            'current_balance' => 1250,
            'is_active' => true,
        ]);
    }
}
