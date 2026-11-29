<?php
namespace App\Http\Controllers;

use App\Services\PredictionService;
use Illuminate\Http\Request;

class PredictionController extends Controller
{
    public function index(PredictionService $service)
    {
        $prediction = $service->predictEndOfMonth();
        return view('predictions.index', compact('prediction'));
    }

    public function simulate(Request $request, PredictionService $service)
    {
        $request->validate([
            'income_change' => 'nullable|numeric',
            'expense_change' => 'nullable|numeric',
            'new_purchase' => 'nullable|numeric',
        ]);

        $incomeChange = $request->input('income_change', 0);
        $expenseChange = $request->input('expense_change', 0);
        $newPurchase = $request->input('new_purchase', 0);

        $result = $service->simulate($incomeChange, $expenseChange, $newPurchase);
        
        return redirect()->route('predictions.index')->with('simulation', $result);
    }
}