<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\FinancialGoal;
use App\Services\SavingsService;
use Illuminate\Http\Request;

class FinancialGoalController extends Controller
{
    public function index()
    {
        $goals = FinancialGoal::where('user_id', auth()->id())->get();
        $accounts = Account::where('user_id', auth()->id())->get();

        return view('goals.index', compact('goals', 'accounts'));
    }

    public function create()
    {
        return view('goals.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'target_amount' => 'required|numeric|min:1',
            'deadline' => 'required|date',
            'priority' => 'required|in:high,medium,low',
        ]);

        $validated['user_id'] = auth()->id();
        FinancialGoal::create($validated);

        return redirect()->route('goals.index')->with('success', 'Target Keuangan berhasil dibuat.');
    }

    public function edit(FinancialGoal $goal)
    {
        $this->authorizeGoal($goal);

        return view('goals.edit', compact('goal'));
    }

    public function update(Request $request, FinancialGoal $goal)
    {
        $this->authorizeGoal($goal);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'target_amount' => 'required|numeric|min:1',
            'deadline' => 'required|date',
            'priority' => 'required|in:high,medium,low',
        ]);

        $goal->update($validated);

        return redirect()->route('goals.index')->with('success', 'Target keuangan berhasil diperbarui.');
    }

    public function destroy(FinancialGoal $goal)
    {
        $this->authorizeGoal($goal);

        $goal->delete();

        return redirect()->route('goals.index')->with('success', 'Target keuangan berhasil dihapus. Kontribusi yang sudah tercatat tetap tersimpan di riwayat transaksi.');
    }

    private function authorizeGoal(FinancialGoal $goal): void
    {
        abort_if($goal->user_id !== auth()->id(), 404);
    }

    public function contribute(Request $request, SavingsService $service)
    {
        $validated = $request->validate([
            'goal_id' => 'required|exists:financial_goals,id',
            'account_id' => 'required|exists:accounts,id',
            'amount' => 'required|numeric|min:1',
            'date' => 'required|date',
        ]);

        try {
            $goal = FinancialGoal::where('user_id', auth()->id())->findOrFail($validated['goal_id']);
            $wasComplete = (float) $goal->current_amount >= (float) $goal->target_amount;

            $service->contributeToGoal($validated);
            $goal->refresh();
            $isComplete = (float) $goal->current_amount >= (float) $goal->target_amount;

            $redirect = redirect()->route('goals.index')->with('success', 'Berhasil menambahkan dana ke target.');

            if (! $wasComplete && $isComplete) {
                $redirect->with('celebration', [
                    'title' => 'Target Keuangan Tercapai!',
                    'message' => 'Selamat! Target '.$goal->name.' telah berhasil dikumpulkan seluruhnya.',
                ]);
            }

            return $redirect;
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
