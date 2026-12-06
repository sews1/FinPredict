<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Wishlist;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class WishlistControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_owner_can_open_the_wishlist_edit_form(): void
    {
        $user = User::factory()->create();
        $wishlist = $this->createWishlist($user);

        $response = $this->actingAs($user)->get(route('wishlists.edit', $wishlist));

        $response->assertOk()
            ->assertViewIs('wishlists.edit')
            ->assertViewHas('wishlist', $wishlist);
    }

    public function test_another_user_cannot_open_the_wishlist_edit_form(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $wishlist = $this->createWishlist($owner);

        $response = $this->actingAs($otherUser)->get(route('wishlists.edit', $wishlist));

        $response->assertNotFound();
    }

    public function test_owner_can_update_wishlist_details(): void
    {
        $user = User::factory()->create();
        $wishlist = $this->createWishlist($user);

        $response = $this->actingAs($user)->put(route('wishlists.update', $wishlist), [
            'name' => 'Updated phone',
            'estimated_price' => 2500000,
            'priority' => 'high',
            'need_level' => 'need',
            'target_date' => '2027-01-15',
        ]);

        $response->assertRedirect(route('wishlists.index'))
            ->assertSessionHas('success', 'Wishlist berhasil diperbarui.');

        $wishlist->refresh();
        $this->assertSame('Updated phone', $wishlist->name);
        $this->assertEquals(2500000.0, (float) $wishlist->estimated_price);
        $this->assertSame('high', $wishlist->priority);
        $this->assertSame('need', $wishlist->need_level);
        $this->assertSame('2027-01-15', $wishlist->target_date->format('Y-m-d'));
    }

    public function test_another_user_cannot_update_a_wishlist(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $wishlist = $this->createWishlist($owner);

        $response = $this->actingAs($otherUser)->put(route('wishlists.update', $wishlist), [
            'name' => 'Changed by another user',
            'estimated_price' => 1,
            'priority' => 'low',
            'need_level' => 'want',
            'target_date' => null,
        ]);

        $response->assertNotFound();
        $this->assertSame('New phone', $wishlist->fresh()->name);
    }

    public function test_owner_can_soft_delete_a_wishlist_item(): void
    {
        $user = User::factory()->create();
        $wishlist = $this->createWishlist($user);

        $response = $this->actingAs($user)->delete(route('wishlists.destroy', $wishlist));

        $response->assertRedirect(route('wishlists.index'))
            ->assertSessionHas('success', 'Barang berhasil dihapus dari Wishlist.');
        $this->assertSoftDeleted($wishlist);
    }

    public function test_another_user_cannot_delete_a_wishlist_item(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $wishlist = $this->createWishlist($owner);

        $response = $this->actingAs($otherUser)->delete(route('wishlists.destroy', $wishlist));

        $response->assertNotFound();
        $this->assertDatabaseHas('wishlists', [
            'id' => $wishlist->id,
            'deleted_at' => null,
        ]);
    }

    private function createWishlist(User $user): Wishlist
    {
        return Wishlist::create([
            'user_id' => $user->id,
            'name' => 'New phone',
            'estimated_price' => 1500000,
            'priority' => 'medium',
            'need_level' => 'want',
            'target_date' => '2026-12-15',
        ]);
    }
}
