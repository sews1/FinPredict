<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\TransactionType;
use App\Services\TransactionService;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TransactionController extends Controller
{
    public function __construct(private TransactionService $transactionService) {}

    public function index(): View
    {
        $transactions = Transaction::with([
            'account',
            'category' => function (BelongsTo $category): void {
                $category->where('user_id', auth()->id());
            },
            'transactionType',
        ])
            ->where('user_id', auth()->id())
            ->orderBy('date', 'desc')
            ->paginate(15);

        return view('transactions.index', compact('transactions'));
    }

    public function create(): View
    {
        $accounts = Account::where('user_id', auth()->id())->where('is_active', true)->get();
        $categories = Category::where('user_id', auth()->id())->get();
        $types = TransactionType::whereIn('code', ['income', 'expense'])->get();

        return view('transactions.create', compact('accounts', 'categories', 'types'));
    }

    public function store(Request $request): RedirectResponse
    {
        $userId = (int) auth()->id();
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

        if (! $this->categoryMatchesTransactionType($userId, $validated)) {
            return back()
                ->withErrors(['category_id' => 'Pilih kategori yang sesuai dengan tipe transaksi.'])
                ->withInput();
        }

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
        if ($transaction->category_id !== null && ! $categories->contains('id', $transaction->category_id)) {
            $archivedCategory = Category::withTrashed()
                ->where('user_id', auth()->id())
                ->whereKey($transaction->category_id)
                ->first();

            if ($archivedCategory !== null) {
                $categories->push($archivedCategory);
            }
        }
        $types = TransactionType::whereIn('code', ['income', 'expense'])->get();

        return view('transactions.edit', compact('transaction', 'accounts', 'categories', 'types'));
    }

    public function update(Request $request, Transaction $transaction): RedirectResponse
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
                    ->where(fn (Builder $query) => $query
                        ->whereNull('deleted_at')
                        ->orWhere('id', $transaction->category_id))),
            ],
            'amount' => 'required|numeric|min:1',
            'date' => 'required|date',
            'description' => 'nullable|string|max:255',
        ]);

        if (! $this->categoryMatchesTransactionType((int) $userId, $validated, true)) {
            return back()
                ->withErrors(['category_id' => 'Pilih kategori yang sesuai dengan tipe transaksi.'])
                ->withInput();
        }

        try {
            $this->transactionService->updateTransaction($transaction, $validated);

            return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil diperbarui.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function destroy(Transaction $transaction): RedirectResponse
    {
        $this->ensureCurrentUserOwns($transaction);

        try {
            $this->transactionService->deleteTransaction($transaction);

            return redirect()->route('transactions.index')->with('success', 'Transaksi dihapus dan saldo dikembalikan.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    private function ensureCurrentUserOwns(Transaction $transaction): void
    {
        abort_unless((int) $transaction->user_id === (int) auth()->id(), 404);
    }

    /**
     * @param  array{category_id: int|string, transaction_type_id: int|string}  $validated
     */
    private function categoryMatchesTransactionType(int $userId, array $validated, bool $allowArchivedCategory = false): bool
    {
        $categoryQuery = Category::query()
            ->where('user_id', $userId)
            ->whereKey($validated['category_id']);

        if ($allowArchivedCategory) {
            $categoryQuery->withTrashed();
        }

        $categoryType = $categoryQuery->value('type');
        $transactionTypeCode = TransactionType::query()
            ->whereKey($validated['transaction_type_id'])
            ->whereIn('code', ['income', 'expense'])
            ->value('code');

        return is_string($categoryType) && $categoryType === $transactionTypeCode;
    }
}
