<?php

namespace App\Services;

use App\Models\Account;
use App\Models\AiChatMessage;
use App\Models\Debt;
use App\Models\FinancialGoal;
use App\Models\Saving;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wishlist;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class AiFinancialConsultant
{
    public function __construct(private readonly FinancialInsightsService $insightsService) {}

    public function ask(User $user, string $message): AiChatMessage
    {
        $apiKey = config('services.openrouter.key');

        if (! is_string($apiKey) || ! str_starts_with(trim($apiKey), 'sk-or-')) {
            throw new RuntimeException('OPENROUTER_API_KEY tidak valid. Key harus dibuat di OpenRouter dan diawali sk-or-.');
        }

        $userMessage = $user->aiChatMessages()->create([
            'role' => 'user',
            'content' => $message,
        ]);

        $financialContext = $this->buildFinancialContext($user);
        $history = $user->aiChatMessages()
            ->latest()
            ->limit(12)
            ->get()
            ->reverse()
            ->map(fn (AiChatMessage $chat) => [
                'role' => $chat->role,
                'content' => $chat->content,
            ])
            ->values()
            ->all();

        $baseUrl = rtrim((string) config('services.openrouter.base_url'), '/');
        $response = Http::acceptJson()
            ->withToken($apiKey)
            ->withHeaders([
                'HTTP-Referer' => (string) config('services.openrouter.site_url'),
                'X-Title' => (string) config('services.openrouter.app_name'),
            ])
            ->connectTimeout(8)
            ->timeout(20)
            ->post($baseUrl.'/chat/completions', [
                'model' => (string) config('services.openrouter.model'),
                'temperature' => 0.6,
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => <<<'PROMPT'
Anda adalah konsultan keuangan pribadi yang bijak, praktis, dan tidak memberikan instruksi berisiko tinggi.
Gunakan data keuangan pengguna yang tersedia untuk memberikan analisis dan saran yang relevan.
Jawab dalam Bahasa Indonesia yang jelas dan empatik.
Berikan ringkasan singkat, diagnosis kondisi keuangan, tindakan prioritas, serta langkah 30 hari ke depan.
Jangan mengklaim bahwa saran adalah nasihat profesional. Sarankan pengguna berkonsultasi dengan ahli bersertifikat untuk keputusan investasi, pajak, hukum, atau hutang yang kompleks.
Jangan menyarankan pinjaman atau transaksi berisiko tinggi untuk menutup utang.
PROMPT
                    ],
                    [
                        'role' => 'system',
                        'content' => "Data keuangan pengguna:\n".$financialContext,
                    ],
                    ...array_slice($history, 0, -1),
                    ['role' => 'user', 'content' => $message],
                ],
            ]);

        if (! $response->successful()) {
            throw new RuntimeException('OpenRouter returned status '.$response->status().': '.$response->json('error.message', 'Unknown API error'));
        }

        $answer = $response->json('choices.0.message.content');

        if (! is_string($answer) || trim($answer) === '') {
            throw new RuntimeException('AI tidak mengembalikan jawaban.');
        }

        return $user->aiChatMessages()->create([
            'role' => 'assistant',
            'content' => trim($answer),
        ]);
    }

    private function buildFinancialContext(User $user): string
    {
        // Pola keuangan terdeteksi otomatis untuk konteks AI.
        $detectedInsights = $this->insightsService->generate($user);
        $healthScore = $this->insightsService->healthScore($user);
        $accounts = Account::where('user_id', $user->id)
            ->where('is_active', true)
            ->get(['name', 'bank_name', 'current_balance']);

        $transactions = Transaction::where('user_id', $user->id)
            ->with('transactionType')
            ->latest('date')
            ->limit(30)
            ->get(['amount', 'date', 'description', 'transaction_type_id']);

        $income = $transactions
            ->filter(fn (Transaction $transaction) => $transaction->transactionType?->code === 'income')
            ->sum(fn (Transaction $transaction) => (float) $transaction->amount);

        $expense = $transactions
            ->filter(fn (Transaction $transaction) => $transaction->transactionType?->code === 'expense')
            ->sum(fn (Transaction $transaction) => (float) $transaction->amount);

        $goals = FinancialGoal::where('user_id', $user->id)
            ->get(['name', 'target_amount', 'current_amount', 'deadline', 'priority']);

        $savings = Saving::where('user_id', $user->id)
            ->get(['name', 'type', 'target_amount', 'current_amount']);

        $debts = Debt::where('user_id', $user->id)
            ->get(['name', 'initial_amount', 'remaining_amount', 'monthly_installment', 'due_date', 'status']);

        $wishlists = Wishlist::where('user_id', $user->id)
            ->get(['name', 'estimated_price', 'priority', 'need_level', 'target_date']);

        return json_encode([
            'currency' => 'IDR',
            'health_score' => $healthScore,
            'detected_patterns' => $detectedInsights->map(fn ($i) => [
                'severity' => $i['type'],
                'title' => $i['title'],
                'message' => $i['message'],
            ])->values(),
            'accounts' => $accounts->map(fn (Account $account) => [
                'name' => $account->name,
                'bank' => $account->bank_name,
                'balance' => (float) $account->current_balance,
            ]),
            'recent_income' => $income,
            'recent_expense' => $expense,
            'recent_transactions' => $transactions->map(fn (Transaction $transaction) => [
                'date' => $transaction->date?->format('Y-m-d'),
                'description' => $transaction->description,
                'amount' => (float) $transaction->amount,
                'type' => $transaction->transactionType?->code,
            ]),
            'goals' => $goals,
            'savings' => $savings,
            'debts' => $debts,
            'wishlists' => $wishlists,
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }
}
