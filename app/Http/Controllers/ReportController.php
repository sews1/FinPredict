<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Services\TransactionCategorySummary;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ReportController extends Controller
{
    public function index(Request $request, TransactionCategorySummary $categorySummary): View
    {
        ['startDate' => $startDate, 'endDate' => $endDate] = $this->validatedDateRange($request);

        $transactions = Transaction::with([
            'account',
            'category' => function (BelongsTo $category): void {
                $category->where('user_id', auth()->id());
            },
            'transactionType',
        ])
            ->where('user_id', auth()->id())
            ->whereBetween('date', [$startDate, $endDate])
            ->orderBy('date', 'asc')
            ->get();

        $totalIncome = $transactions->filter(fn ($t) => $t->transactionType->code === 'income')->sum('amount');
        $totalExpense = $transactions->filter(fn ($t) => $t->transactionType->code === 'expense')->sum('amount');
        $categoryStats = $categorySummary->forPeriod((int) auth()->id(), $startDate, $endDate);

        return view('reports.index', compact('transactions', 'startDate', 'endDate', 'totalIncome', 'totalExpense', 'categoryStats'));
    }

    public function exportPdf(Request $request, TransactionCategorySummary $categorySummary): Response
    {
        ['startDate' => $startDate, 'endDate' => $endDate] = $this->validatedDateRange($request);

        $transactions = Transaction::with([
            'account',
            'category' => function (BelongsTo $category): void {
                $category->where('user_id', auth()->id());
            },
            'transactionType',
        ])
            ->where('user_id', auth()->id())
            ->whereBetween('date', [$startDate, $endDate])
            ->orderBy('date', 'asc')
            ->get();

        $totalIncome = $transactions->filter(fn ($t) => $t->transactionType->code === 'income')->sum('amount');
        $totalExpense = $transactions->filter(fn ($t) => $t->transactionType->code === 'expense')->sum('amount');
        $categoryStats = $categorySummary->forPeriod((int) auth()->id(), $startDate, $endDate);

        $pdf = Pdf::loadView('reports.pdf', compact('transactions', 'startDate', 'endDate', 'totalIncome', 'totalExpense', 'categoryStats'));

        return $pdf->download('Laporan_Keuangan_'.$startDate.'_sd_'.$endDate.'.pdf');
    }

    /**
     * @return array{startDate: string, endDate: string}
     */
    private function validatedDateRange(Request $request): array
    {
        $request->merge([
            'start_date' => $request->input('start_date') ?: now()->startOfMonth()->format('Y-m-d'),
            'end_date' => $request->input('end_date') ?: now()->endOfMonth()->format('Y-m-d'),
        ]);

        $validated = $request->validate([
            'start_date' => ['required', 'date_format:Y-m-d'],
            'end_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:start_date'],
        ]);

        return [
            'startDate' => $validated['start_date'],
            'endDate' => $validated['end_date'],
        ];
    }
}
