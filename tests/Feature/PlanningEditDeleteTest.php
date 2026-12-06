<?php

namespace Tests\Feature;

use App\Models\Debt;
use App\Models\FinancialGoal;
use App\Models\Saving;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class PlanningEditDeleteTest extends TestCase
{
    use LazilyRefreshDatabase;

    // ---- Savings ----

    public function test_owner_can_open_savings_edit_form(): void
    {
        $user = User::factory()->create();
        $saving = Saving::create([
            'user_id' => $user->id,
            'name' => 'Dana Darurat',
            'type' => 'emergency',
            'target_amount' => 10000000,
            'current_amount' => 2500000,
        ]);

        $response = $this->actingAs($user)->get(route('savings.edit', $saving));

        $response->assertOk()->assertViewIs('savings.edit');
    }

    public function test_owner_can_update_savings(): void
    {
        $user = User::factory()->create();
        $saving = Saving::create([
            'user_id' => $user->id,
            'name' => 'Dana Darurat',
            'type' => 'emergency',
            'target_amount' => 10000000,
            'current_amount' => 2500000,
        ]);

        $response = $this->actingAs($user)->put(route('savings.update', $saving), [
            'name' => 'Dana Darurat Baru',
            'type' => 'long_term',
            'target_amount' => 15000000,
        ]);

        $response->assertRedirect(route('savings.index'))
            ->assertSessionHas('success', 'Pos tabungan berhasil diperbarui.');

        $saving->refresh();
        $this->assertSame('Dana Darurat Baru', $saving->name);
        $this->assertSame('long_term', $saving->type);
        $this->assertEquals(15000000.0, (float) $saving->target_amount);
        // Saldo terkumpul tidak boleh berubah dari formulir edit.
        $this->assertEquals(2500000.0, (float) $saving->current_amount);
    }

    public function test_owner_can_delete_savings(): void
    {
        $user = User::factory()->create();
        $saving = Saving::create([
            'user_id' => $user->id,
            'name' => 'Dana Darurat',
            'type' => 'emergency',
            'current_amount' => 0,
        ]);

        $response = $this->actingAs($user)->delete(route('savings.destroy', $saving));

        $response->assertRedirect(route('savings.index'));
        $this->assertSoftDeleted($saving);
    }

    public function test_another_user_cannot_update_or_delete_savings(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $saving = Saving::create([
            'user_id' => $owner->id,
            'name' => 'Dana Darurat',
            'type' => 'emergency',
            'current_amount' => 0,
        ]);

        $this->actingAs($otherUser)->put(route('savings.update', $saving), [
            'name' => 'Hacked',
            'type' => 'investment',
            'target_amount' => null,
        ])->assertNotFound();

        $this->actingAs($otherUser)->delete(route('savings.destroy', $saving))->assertNotFound();

        $this->assertNotNull($saving->fresh());
        $this->assertSame('Dana Darurat', $saving->fresh()->name);
    }

    // ---- Goals ----

    public function test_owner_can_open_goal_edit_form(): void
    {
        $user = User::factory()->create();
        $goal = FinancialGoal::create([
            'user_id' => $user->id,
            'name' => 'Beli Laptop',
            'target_amount' => 15000000,
            'current_amount' => 0,
            'deadline' => '2027-06-30',
            'priority' => 'high',
        ]);

        $response = $this->actingAs($user)->get(route('goals.edit', $goal));

        $response->assertOk()->assertViewIs('goals.edit');
    }

    public function test_owner_can_update_goal(): void
    {
        $user = User::factory()->create();
        $goal = FinancialGoal::create([
            'user_id' => $user->id,
            'name' => 'Beli Laptop',
            'target_amount' => 15000000,
            'current_amount' => 4000000,
            'deadline' => '2027-06-30',
            'priority' => 'high',
        ]);

        $response = $this->actingAs($user)->put(route('goals.update', $goal), [
            'name' => 'Beli Laptop Gaming',
            'target_amount' => 20000000,
            'deadline' => '2027-12-31',
            'priority' => 'medium',
        ]);

        $response->assertRedirect(route('goals.index'))
            ->assertSessionHas('success', 'Target keuangan berhasil diperbarui.');

        $goal->refresh();
        $this->assertSame('Beli Laptop Gaming', $goal->name);
        $this->assertEquals(20000000.0, (float) $goal->target_amount);
        $this->assertEquals(4000000.0, (float) $goal->current_amount);
        $this->assertSame('2027-12-31', $goal->deadline->format('Y-m-d'));
        $this->assertSame('medium', $goal->priority);
    }

    public function test_owner_can_delete_goal(): void
    {
        $user = User::factory()->create();
        $goal = FinancialGoal::create([
            'user_id' => $user->id,
            'name' => 'Beli Laptop',
            'target_amount' => 15000000,
            'current_amount' => 0,
            'deadline' => '2027-06-30',
            'priority' => 'high',
        ]);

        $response = $this->actingAs($user)->delete(route('goals.destroy', $goal));

        $response->assertRedirect(route('goals.index'));
        $this->assertSoftDeleted($goal);
    }

    public function test_another_user_cannot_update_or_delete_goal(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $goal = FinancialGoal::create([
            'user_id' => $owner->id,
            'name' => 'Beli Laptop',
            'target_amount' => 15000000,
            'current_amount' => 0,
            'deadline' => '2027-06-30',
            'priority' => 'high',
        ]);

        $this->actingAs($otherUser)->put(route('goals.update', $goal), [
            'name' => 'Hacked',
            'target_amount' => 1,
            'deadline' => '2027-06-30',
            'priority' => 'low',
        ])->assertNotFound();

        $this->actingAs($otherUser)->delete(route('goals.destroy', $goal))->assertNotFound();

        $this->assertNotNull($goal->fresh());
    }

    // ---- Debts ----

    public function test_owner_can_open_debt_edit_form(): void
    {
        $user = User::factory()->create();
        $debt = $this->createDebt($user);

        $response = $this->actingAs($user)->get(route('debts.edit', $debt));

        $response->assertOk()->assertViewIs('debts.edit');
    }

    public function test_owner_can_update_debt_and_remaining_follows_initial_amount(): void
    {
        $user = User::factory()->create();
        $debt = $this->createDebt($user, [
            'initial_amount' => 25000000,
            'remaining_amount' => 20000000,
        ]);

        $response = $this->actingAs($user)->put(route('debts.update', $debt), [
            'name' => 'Kredit Motor',
            'initial_amount' => 30000000,
            'start_date' => '2026-11-01',
            'due_date' => '2028-11-01',
            'monthly_installment' => 2000000,
            'interest_rate' => 5,
        ]);

        $response->assertRedirect(route('debts.index'))
            ->assertSessionHas('success', 'Data utang berhasil diperbarui.');

        $debt->refresh();
        $this->assertSame('Kredit Motor', $debt->name);
        // Initial naik 5.000.000, sisa harus ikut naik 5.000.000.
        $this->assertEquals(30000000.0, (float) $debt->initial_amount);
        $this->assertEquals(25000000.0, (float) $debt->remaining_amount);
        $this->assertEquals(2000000.0, (float) $debt->monthly_installment);
        $this->assertEquals(5.0, (float) $debt->interest_rate);
    }

    public function test_debt_update_marks_paid_when_remaining_reaches_zero(): void
    {
        $user = User::factory()->create();
        $debt = $this->createDebt($user, [
            'initial_amount' => 25000000,
            'remaining_amount' => 20000000,
        ]);

        $this->actingAs($user)->put(route('debts.update', $debt), [
            'name' => 'Kredit Motor',
            'initial_amount' => 5000000, // turun 20.000.000
            'start_date' => '2026-11-01',
            'due_date' => '2028-11-01',
            'monthly_installment' => 2000000,
            'interest_rate' => null,
        ])->assertRedirect(route('debts.index'));

        $debt->refresh();
        $this->assertEquals(0.0, (float) $debt->remaining_amount);
        $this->assertSame('paid', $debt->status);
    }

    public function test_debt_update_reactivates_paid_debt_when_balance_is_increased(): void
    {
        $user = User::factory()->create();
        $debt = $this->createDebt($user, [
            'initial_amount' => 25000000,
            'remaining_amount' => 0,
            'status' => 'paid',
        ]);

        $this->actingAs($user)->put(route('debts.update', $debt), [
            'name' => 'Kredit Motor',
            'initial_amount' => 30000000,
            'start_date' => '2026-11-01',
            'due_date' => '2028-11-01',
            'monthly_installment' => 2000000,
            'interest_rate' => 5,
        ])->assertRedirect(route('debts.index'));

        $debt->refresh();
        $this->assertSame(5000000.0, (float) $debt->remaining_amount);
        $this->assertSame('active', $debt->status);
    }

    public function test_owner_can_delete_debt(): void
    {
        $user = User::factory()->create();
        $debt = $this->createDebt($user);

        $response = $this->actingAs($user)->delete(route('debts.destroy', $debt));

        $response->assertRedirect(route('debts.index'));
        $this->assertSoftDeleted($debt);
    }

    public function test_another_user_cannot_update_or_delete_debt(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $debt = $this->createDebt($owner);

        $this->actingAs($otherUser)->put(route('debts.update', $debt), [
            'name' => 'Hacked',
            'initial_amount' => 1,
            'start_date' => '2026-11-01',
            'due_date' => '2028-11-01',
            'monthly_installment' => 1,
            'interest_rate' => null,
        ])->assertNotFound();

        $this->actingAs($otherUser)->delete(route('debts.destroy', $debt))->assertNotFound();

        $this->assertNotNull($debt->fresh());
    }

    private function createDebt(User $user, array $overrides = []): Debt
    {
        return Debt::create(array_merge([
            'user_id' => $user->id,
            'name' => 'Kredit Motor BCA',
            'initial_amount' => 25000000,
            'remaining_amount' => 25000000,
            'start_date' => '2026-11-01',
            'due_date' => '2028-11-01',
            'monthly_installment' => 1500000,
            'interest_rate' => 0,
            'status' => 'active',
        ], $overrides));
    }
}
