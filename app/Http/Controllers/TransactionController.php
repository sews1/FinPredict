<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\TransactionType;
use App\Services\TransactionService;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TransactionController extends Controller
{
    protected $transactionService;

    public function __construct(TransactionService $transactionService)
    {
        $this->transactionService = $transactionService;
    }

    public function index()
    {
        $transactions = Transaction::with(['account', 'category', 'transactionType'])
            ->where('user_id', auth()->id())
            ->orderBy('date', 'desc')
            ->paginate(15);

        return view('transactions.index', compact('transactions'));
    }

    public function create()
    {
        $accounts = Account::where('user_id', auth()->id())->where('is_active', true)->get();
        $categories = Category::where('user_id', auth()->id())->get();
        $types = TransactionType::whereIn('code', ['income', 'expense'])->get();

        return view('transactions.create', compact('accounts', 'categories', 'types'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'account_id' => 'required|exists:accounts,id',
            'transaction_type_id' => 'required|exists:transaction_types,id',
            'category_id' => 'required|exists:categories,id',
            'amount' => 'required|numeric|min:1',
            'date' => 'required|date',
            'description' => 'nullable|string|max:255',
        ]);

        try {
            $this->transactionService->createTransaction($validated);

            return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil dicatat.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function edit(Transaction $transaction): View
    {
        $this->ensureCurrentUserOwns($transaction);

        $accounts = Account::where('user_id', auth()->id())->where('is_active', true)->get();
        $categories = Category::where('user_id', auth()->id())->get();
        $types = TransactionType::whereIn('code', ['income', 'expense'])->get();

        return view('transactions.edit', compact('transaction', 'accounts', 'categories', 'types'));
    }

    public function update(Request $request, Transaction $transaction, TransactionService $service): RedirectResponse
    {
        $this->ensureCurrentUserOwns($transaction);

        $userId = auth()->id();
        $validated = $request->validate([
            'account_id' => [
                'required',
                Rule::exists('accounts', 'id')->where(fn (Builder $query) => $query
                    ->where('user_id', $userId)
                    ->where('is_active', true)
                    ->whereNull('deleted_at')),
            ],
            'transaction_type_id' => [
                'required',
                Rule::exists('transaction_types', 'id')->where(fn (Builder $query) => $query
                    ->whereIn('code', ['income', 'expense'])),
            ],
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')->where(fn (Builder $query) => $query
                    ->where('user_id', $userId)
                    ->whereNull('deleted_at')),
            ],
            'amount' => 'required|numeric|min:1',
            'date' => 'required|date',
            'description' => 'nullable|string|max:255',
        ]);

        try {
            $service->updateTransaction($transaction, $validated);

            return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil diperbarui.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function destroy(Transaction $transaction, TransactionService $service): RedirectResponse
    {
        $this->ensureCurrentUserOwns($transaction);

        try {
            $service->deleteTransaction($transaction);

            return redirect()->route('transactions.index')->with('success', 'Transaksi dihapus dan saldo dikembalikan.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    private function ensureCurrentUserOwns(Transaction $transaction): void
    {
        abort_unless((int) $transaction->user_id === (int) auth()->id(), 404);
    }
}
