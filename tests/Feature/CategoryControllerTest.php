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

class CategoryControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guest_is_redirected_to_login_from_category_management(): void
    {
        $response = $this->get(route('categories.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_index_lists_only_the_current_users_categories(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $category = Category::create(['user_id' => $user->id, 'name' => 'Gaji', 'type' => 'income']);
        Category::create(['user_id' => $otherUser->id, 'name' => 'Private', 'type' => 'expense']);
        $otherAccount = $this->createAccount($otherUser);
        $incomeType = TransactionType::firstOrCreate(['code' => 'income'], ['name' => 'Income']);
        Transaction::create([
            'user_id' => $otherUser->id,
            'account_id' => $otherAccount->id,
            'category_id' => $category->id,
            'transaction_type_id' => $incomeType->id,
            'amount' => 100,
            'date' => '2026-11-29',
        ]);

        $response = $this->actingAs($user)->get(route('categories.index'));

        $response->assertOk()
            ->assertViewIs('categories.index')
            ->assertSee('Gaji')
            ->assertDontSee('Private')
            ->assertViewHas('categories', fn ($categories): bool => (int) $categories->firstWhere('id', $category->id)->transactions_count === 0);
    }

    public function test_owner_can_create_a_category_for_transactions(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('categories.store'), [
            'name' => 'Transportasi',
            'type' => 'expense',
        ]);

        $response->assertRedirect(route('categories.index'))
            ->assertSessionHas('success', 'Kategori berhasil ditambahkan.');
        $this->assertDatabaseHas('categories', [
            'user_id' => $user->id,
            'name' => 'Transportasi',
            'type' => 'expense',
            'deleted_at' => null,
        ]);
    }

    public function test_category_names_may_repeat_for_different_transaction_types(): void
    {
        $user = User::factory()->create();
        Category::create(['user_id' => $user->id, 'name' => 'Lainnya', 'type' => 'income']);

        $response = $this->actingAs($user)->post(route('categories.store'), [
            'name' => 'Lainnya',
            'type' => 'expense',
        ]);

        $response->assertRedirect(route('categories.index'));
        $this->assertDatabaseHas('categories', [
            'user_id' => $user->id,
            'name' => 'Lainnya',
            'type' => 'expense',
            'deleted_at' => null,
        ]);
    }

    public function test_owner_receives_a_validation_message_for_a_duplicate_category(): void
    {
        $user = User::factory()->create();
        Category::create(['user_id' => $user->id, 'name' => 'Belanja', 'type' => 'expense']);

        $response = $this->actingAs($user)->post(route('categories.store'), [
            'name' => 'Belanja',
            'type' => 'expense',
        ]);

        $response->assertSessionHasErrors([
            'name' => 'Nama kategori ini sudah digunakan untuk tipe yang sama.',
        ]);
        $this->assertSame(1, Category::where('user_id', $user->id)->where('name', 'Belanja')->count());
    }

    public function test_owner_can_update_category_name_and_type_when_it_has_no_transactions(): void
    {
        $user = User::factory()->create();
        $category = Category::create(['user_id' => $user->id, 'name' => 'Belanja', 'type' => 'expense']);

        $response = $this->actingAs($user)->put(route('categories.update', $category), [
            'name' => 'Hobi',
            'type' => 'income',
        ]);

        $response->assertRedirect(route('categories.index'))
            ->assertSessionHas('success', 'Kategori berhasil diperbarui.');
        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => 'Hobi',
            'type' => 'income',
        ]);
    }

    public function test_category_type_cannot_change_after_a_transaction_uses_it(): void
    {
        $user = User::factory()->create();
        $category = Category::create(['user_id' => $user->id, 'name' => 'Gaji', 'type' => 'income']);
        $account = $this->createAccount($user);
        $incomeType = TransactionType::firstOrCreate(['code' => 'income'], ['name' => 'Income']);
        $transaction = Transaction::create([
            'user_id' => $user->id,
            'account_id' => $account->id,
            'category_id' => $category->id,
            'transaction_type_id' => $incomeType->id,
            'amount' => 100,
            'date' => '2026-11-29',
        ]);

        $response = $this->actingAs($user)->put(route('categories.update', $category), [
            'name' => 'Gaji',
            'type' => 'expense',
        ]);

        $response->assertSessionHasErrors([
            'type' => 'Tipe kategori tidak dapat diubah karena sudah digunakan oleh transaksi.',
        ]);
        $this->assertSame('income', $category->fresh()->type);
        $this->assertSame($category->id, $transaction->fresh()->category_id);
    }

    public function test_edit_form_marks_the_type_as_locked_when_transactions_use_the_category(): void
    {
        $user = User::factory()->create();
        $category = Category::create(['user_id' => $user->id, 'name' => 'Gaji', 'type' => 'income']);
        $account = $this->createAccount($user);
        $incomeType = TransactionType::firstOrCreate(['code' => 'income'], ['name' => 'Income']);
        Transaction::create([
            'user_id' => $user->id,
            'account_id' => $account->id,
            'category_id' => $category->id,
            'transaction_type_id' => $incomeType->id,
            'amount' => 100,
            'date' => '2026-11-29',
        ]);

        $response = $this->actingAs($user)->get(route('categories.edit', $category));

        $response->assertOk()
            ->assertViewIs('categories.edit')
            ->assertViewHas('hasTransactions', true)
            ->assertSee('Jenis kategori dikunci');
    }

    public function test_another_user_cannot_update_a_category(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $category = Category::create(['user_id' => $owner->id, 'name' => 'Private', 'type' => 'expense']);

        $response = $this->actingAs($otherUser)->put(route('categories.update', $category), [
            'name' => 'Changed',
            'type' => 'expense',
        ]);

        $response->assertNotFound();
        $this->assertSame('Private', $category->fresh()->name);
    }

    public function test_archiving_a_category_preserves_its_transaction_history(): void
    {
        $user = User::factory()->create();
        $category = Category::create(['user_id' => $user->id, 'name' => 'Makanan', 'type' => 'expense']);
        $account = $this->createAccount($user);
        $expenseType = TransactionType::firstOrCreate(['code' => 'expense'], ['name' => 'Expense']);
        $transaction = Transaction::create([
            'user_id' => $user->id,
            'account_id' => $account->id,
            'category_id' => $category->id,
            'transaction_type_id' => $expenseType->id,
            'amount' => 50,
            'date' => '2026-11-29',
        ]);

        $response = $this->actingAs($user)->delete(route('categories.destroy', $category));

        $response->assertRedirect(route('categories.index'))
            ->assertSessionHas('success', 'Kategori diarsipkan. Riwayat transaksi tetap dipertahankan.');
        $this->assertSoftDeleted($category);
        $this->assertSame('Makanan', $transaction->fresh()->category->name);
    }

    private function createAccount(User $user): Account
    {
        $accountType = AccountType::create(['name' => 'Checking']);

        return Account::create([
            'user_id' => $user->id,
            'account_type_id' => $accountType->id,
            'name' => 'Main account',
            'initial_balance' => 1000,
            'current_balance' => 1000,
            'is_active' => true,
        ]);
    }
}
