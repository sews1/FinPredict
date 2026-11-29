<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    private const TYPES = ['income', 'expense'];

    public function index(): View
    {
        $categories = Category::query()
            ->where('user_id', auth()->id())
            ->withCount([
                'transactions' => fn (EloquentBuilder $query): EloquentBuilder => $query
                    ->whereColumn('transactions.user_id', 'categories.user_id'),
            ])
            ->orderBy('type')
            ->orderBy('name')
            ->get();

        return view('categories.index', compact('categories'));
    }

    public function create(): View
    {
        return view('categories.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $userId = (int) auth()->id();
        $validated = $request->validate($this->validationRules($request, $userId), [
            'name.unique' => 'Nama kategori ini sudah digunakan untuk tipe yang sama.',
        ]);

        Category::create([
            'user_id' => $userId,
            'name' => $validated['name'],
            'type' => $validated['type'],
        ]);

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(Category $category): View
    {
        $this->ensureCurrentUserOwns($category);
        $hasTransactions = $category->transactions()
            ->where('user_id', $category->user_id)
            ->withTrashed()
            ->exists();

        return view('categories.edit', compact('category', 'hasTransactions'));
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $this->ensureCurrentUserOwns($category);

        $userId = (int) auth()->id();
        $validated = $request->validate($this->validationRules($request, $userId, $category), [
            'name.unique' => 'Nama kategori ini sudah digunakan untuk tipe yang sama.',
        ]);

        $hasTransactions = $category->transactions()
            ->where('user_id', $userId)
            ->withTrashed()
            ->exists();

        if ($hasTransactions && $validated['type'] !== $category->type) {
            return back()
                ->withErrors(['type' => 'Tipe kategori tidak dapat diubah karena sudah digunakan oleh transaksi.'])
                ->withInput();
        }

        $category->update($validated);

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        $this->ensureCurrentUserOwns($category);
        $category->delete();

        return redirect()->route('categories.index')
            ->with('success', 'Kategori diarsipkan. Riwayat transaksi tetap dipertahankan.');
    }

    private function validationRules(Request $request, int $userId, ?Category $category = null): array
    {
        $nameRule = Rule::unique('categories', 'name')
            ->where(fn (Builder $query): Builder => $query
                ->where('user_id', $userId)
                ->where('type', $request->input('type')))
            ->withoutTrashed();

        if ($category !== null) {
            $nameRule->ignore($category);
        }

        return [
            'name' => ['required', 'string', 'max:255', $nameRule],
            'type' => ['required', Rule::in(self::TYPES)],
        ];
    }

    private function ensureCurrentUserOwns(Category $category): void
    {
        abort_unless((int) $category->user_id === (int) auth()->id(), 404);
    }
}
