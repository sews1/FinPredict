<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Wishlist;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index()
    {
        $wishlists = Wishlist::where('user_id', auth()->id())->get();
        // Hitung total saldo untuk rekomendasi
        $totalBalance = Account::where('user_id', auth()->id())->sum('current_balance');

        return view('wishlists.index', compact('wishlists', 'totalBalance'));
    }

    public function create()
    {
        return view('wishlists.create');
    }

    public function edit(Wishlist $wishlist): View
    {
        $this->ensureCurrentUserOwns($wishlist);

        return view('wishlists.edit', compact('wishlist'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'estimated_price' => 'required|numeric|min:1',
            'priority' => 'required|in:high,medium,low',
            'need_level' => 'required|in:need,want',
            'target_date' => 'nullable|date',
        ]);

        $validated['user_id'] = auth()->id();
        Wishlist::create($validated);

        return redirect()->route('wishlists.index')->with('success', 'Barang berhasil ditambahkan ke Wishlist.');
    }

    public function update(Request $request, Wishlist $wishlist): RedirectResponse
    {
        $this->ensureCurrentUserOwns($wishlist);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'estimated_price' => 'required|numeric|min:1',
            'priority' => 'required|in:high,medium,low',
            'need_level' => 'required|in:need,want',
            'target_date' => 'nullable|date',
        ]);

        $wishlist->update($validated);

        return redirect()->route('wishlists.index')->with('success', 'Wishlist berhasil diperbarui.');
    }

    public function destroy(Wishlist $wishlist): RedirectResponse
    {
        $this->ensureCurrentUserOwns($wishlist);
        $wishlist->delete();

        return redirect()->route('wishlists.index')->with('success', 'Barang berhasil dihapus dari Wishlist.');
    }

    private function ensureCurrentUserOwns(Wishlist $wishlist): void
    {
        abort_unless((int) $wishlist->user_id === (int) auth()->id(), 404);
    }
}
