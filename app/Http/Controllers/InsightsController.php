<?php

namespace App\Http\Controllers;

use App\Services\FinancialInsightsService;
use Illuminate\Contracts\View\View;

class InsightsController extends Controller
{
    public function index(FinancialInsightsService $insightsService): View
    {
        $insights = $insightsService->generate();
        $healthScore = $insightsService->healthScore();

        return view('insights.index', compact('insights', 'healthScore'));
    }
}
