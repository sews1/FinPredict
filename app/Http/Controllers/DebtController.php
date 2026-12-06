<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Debt;
use App\Services\DebtService;
use Illuminate\Http\Request;

class DebtController extends Controller
{
    public function index()
    {
        $debts = Debt::where('user_id', auth()->id())->get();
        $accounts = Account::where('user_id', auth()->id())->where('is_active', true)->get();

        return view('debts.index', compact('debts', 'accounts'));
    }

    public function create()
    {
        return view('debts.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'initial_amount' => 'required|numeric|min:1',
            'start_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:start_date',
            'monthly_installment' => 'required|numeric|min:1',
            'interest_rate' => 'nullable|numeric|min:0',
        ]);

        $validated['user_id'] = auth()->id();
        $validated['remaining_amount'] = $validated['initial_amount']; // Sisa awal = total awal
        $validated['interest_rate'] = $validated['interest_rate'] ?? 0;

        Debt::create($validated);

        return redirect()->route('debts.index')->with('success', 'Data utang berhasil ditambahkan.');
    }

    public function edit(Debt $debt)
    {
        $this->authorizeDebt($debt);

        return view('debts.edit', compact('debt'));
    }

    public function update(Request $request, Debt $debt)
    {
        $this->authorizeDebt($debt);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'initial_amount' => 'required|numeric|min:1',
            'start_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:start_date',
            'monthly_installment' => 'required|numeric|min:1',
            'interest_rate' => 'nullable|numeric|min:0',
        ]);

        // Geser sisa utang mengikuti perubahan total awal,
        // riwayat pembayaran tetap tidak berubah.
        $delta = (float) $validated['initial_amount'] - (float) $debt->initial_amount;
        $newRemaining = max(0, (float) $debt->remaining_amount + $delta);

        $debt->update([
            'name' => $validated['name'],
            'initial_amount' => $validated['initial_amount'],
            'start_date' => $validated['start_date'],
            'due_date' => $validated['due_date'],
            'monthly_installment' => $validated['monthly_installment'],
            'interest_rate' => $validated['interest_rate'] ?? 0,
            'remaining_amount' => $newRemaining,
            'status' => $newRemaining <= 0 ? 'paid' : 'active',
        ]);

        return redirect()->route('debts.index')->with('success', 'Data utang berhasil diperbarui.');
    }

    public function destroy(Debt $debt)
    {
        $this->authorizeDebt($debt);

        $debt->delete();

        return redirect()->route('debts.index')->with('success', 'Data utang berhasil dihapus. Pembayaran yang sudah tercatat tetap tersimpan di riwayat transaksi.');
    }

    private function authorizeDebt(Debt $debt): void
    {
        abort_if($debt->user_id !== auth()->id(), 404);
    }

    public function pay(Request $request, DebtService $service)
    {
        $validated = $request->validate([
            'debt_id' => 'required|exists:debts,id',
            'account_id' => 'required|exists:accounts,id',
            'amount' => 'required|numeric|min:1',
            'date' => 'required|date',
        ]);

        try {
            $debt = Debt::where('user_id', auth()->id())->findOrFail($validated['debt_id']);

            $service->payDebt($validated);
            $debt->refresh();

            $redirect = redirect()->route('debts.index')->with('success', 'Pembayaran utang berhasil.');

            if ($debt->status === 'paid') {
                $redirect->with('celebration', [
                    'title' => 'Utang Telah Lunas!',
                    'message' => 'Hebat! Utang '.$debt->name.' kini sudah lunas. Keuangan Anda semakin sehat.',
                ]);
            }

            return $redirect;
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
