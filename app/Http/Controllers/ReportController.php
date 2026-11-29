<?php
namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->input('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->endOfMonth()->format('Y-m-d'));

        $transactions = Transaction::with(['account', 'category', 'transactionType'])
            ->where('user_id', auth()->id())
            ->whereBetween('date', [$startDate, $endDate])
            ->orderBy('date', 'asc')
            ->get();

        $totalIncome = $transactions->filter(fn($t) => $t->transactionType->code === 'income')->sum('amount');
        $totalExpense = $transactions->filter(fn($t) => $t->transactionType->code === 'expense')->sum('amount');

        return view('reports.index', compact('transactions', 'startDate', 'endDate', 'totalIncome', 'totalExpense'));
    }

    public function exportPdf(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $transactions = Transaction::with(['account', 'category', 'transactionType'])
            ->where('user_id', auth()->id())
            ->whereBetween('date', [$startDate, $endDate])
            ->orderBy('date', 'asc')
            ->get();

        $totalIncome = $transactions->filter(fn($t) => $t->transactionType->code === 'income')->sum('amount');
        $totalExpense = $transactions->filter(fn($t) => $t->transactionType->code === 'expense')->sum('amount');

        $pdf = Pdf::loadView('reports.pdf', compact('transactions', 'startDate', 'endDate', 'totalIncome', 'totalExpense'));
        return $pdf->download('Laporan_Keuangan_' . $startDate . '_sd_' . $endDate . '.pdf');
    }
}