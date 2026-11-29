<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\AccountType;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    public function index()
    {
        $accounts = Account::with('accountType')->where('user_id', auth()->id())->get();

        return view('accounts.index', compact('accounts'));
    }

    public function create()
    {
        $accountTypes = AccountType::all();

        return view('accounts.create', compact('accountTypes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'account_type_id' => 'required|exists:account_types,id',
            'initial_balance' => 'required|numeric|min:0',
            'bank_name' => 'nullable|string|max:255',
        ]);

        $validated['user_id'] = auth()->id();
        $validated['current_balance'] = $validated['initial_balance']; // Saldo awal = saldo saat ini

        Account::create($validated);

        return redirect()->route('accounts.index')->with('success', 'Rekening berhasil ditambahkan.');
    }

    public function edit(Account $account): View
    {
        $this->ensureCurrentUserOwns($account);

        $accountTypes = AccountType::all();

        return view('accounts.edit', compact('account', 'accountTypes'));
    }

    public function update(Request $request, Account $account): RedirectResponse
    {
        $this->ensureCurrentUserOwns($account);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'account_type_id' => 'required|exists:account_types,id',
            'bank_name' => 'nullable|string|max:255',
        ]);

        $account->update($validated);

        return redirect()->route('accounts.index')->with('success', 'Rekening berhasil diperbarui.');
    }

    public function destroy(Account $account): RedirectResponse
    {
        $this->ensureCurrentUserOwns($account);
        $account->delete();

        return redirect()->route('accounts.index')->with('success', 'Rekening berhasil dihapus.');
    }

    private function ensureCurrentUserOwns(Account $account): void
    {
        abort_unless((int) $account->user_id === (int) auth()->id(), 404);
    }
}
