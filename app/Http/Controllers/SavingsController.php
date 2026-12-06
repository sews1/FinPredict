<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Saving;
use App\Services\SavingsService;
use Illuminate\Http\Request;

class SavingsController extends Controller
{
    public function index()
    {
        $savings = Saving::where('user_id', auth()->id())->get();
        $accounts = Account::where('user_id', auth()->id())->get();

        return view('savings.index', compact('savings', 'accounts'));
    }

    public function create()
    {
        return view('savings.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:emergency,goal,short_term,long_term,investment',
            'target_amount' => 'nullable|numeric|min:1',
        ]);

        $validated['user_id'] = auth()->id();
        Saving::create($validated);

        return redirect()->route('savings.index')->with('success', 'Pos Tabungan berhasil dibuat.');
    }

    public function edit(Saving $saving)
    {
        $this->authorizeSaving($saving);

        return view('savings.edit', compact('saving'));
    }

    public function update(Request $request, Saving $saving)
    {
        $this->authorizeSaving($saving);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:emergency,goal,short_term,long_term,investment',
            'target_amount' => 'nullable|numeric|min:1',
        ]);

        $saving->update($validated);

        return redirect()->route('savings.index')->with('success', 'Pos tabungan berhasil diperbarui.');
    }

    public function destroy(Saving $saving)
    {
        $this->authorizeSaving($saving);

        $saving->delete();

        return redirect()->route('savings.index')->with('success', 'Pos tabungan berhasil dihapus. Setoran yang sudah tercatat tetap tersimpan di riwayat transaksi.');
    }

    private function authorizeSaving(Saving $saving): void
    {
        abort_if($saving->user_id !== auth()->id(), 404);
    }

    public function deposit(Request $request, SavingsService $service)
    {
        $validated = $request->validate([
            'saving_id' => 'required|exists:savings,id',
            'account_id' => 'required|exists:accounts,id',
            'amount' => 'required|numeric|min:1',
            'date' => 'required|date',
        ]);

        try {
            $saving = Saving::where('user_id', auth()->id())->findOrFail($validated['saving_id']);
            $wasComplete = $saving->target_amount
                && (float) $saving->current_amount >= (float) $saving->target_amount;

            $service->depositToSaving($validated);
            $saving->refresh();
            $isComplete = $saving->target_amount
                && (float) $saving->current_amount >= (float) $saving->target_amount;

            $redirect = redirect()->route('savings.index')->with('success', 'Berhasil menabung.');

            if (! $wasComplete && $isComplete) {
                $redirect->with('celebration', [
                    'title' => 'Target Tabungan Tercapai!',
                    'message' => 'Selamat! Pos tabungan '.$saving->name.' telah mencapai target Rp '.number_format($saving->target_amount, 0, ',', '.').'.',
                ]);
            }

            return $redirect;
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
