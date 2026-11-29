<?php

namespace App\Http\Controllers;

use App\Services\AiFinancialConsultant;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AiConsultantController extends Controller
{
    public function index(): View
    {
        $messages = auth()->user()
            ->aiChatMessages()
            ->latest()
            ->limit(40)
            ->get()
            ->reverse()
            ->values();

        $apiKey = trim((string) config('services.openrouter.key'));
        $isConfigured = str_starts_with($apiKey, 'sk-or-');

        return view('ai-consultant.index', compact('messages', 'isConfigured'));
    }

    public function store(Request $request, AiFinancialConsultant $consultant): RedirectResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'min:3', 'max:2000'],
        ]);

        $apiKey = trim((string) config('services.openrouter.key'));

        if (! str_starts_with($apiKey, 'sk-or-')) {
            return back()
                ->withInput()
                ->with('error', 'API key tidak valid untuk OpenRouter. Buat key di OpenRouter dan pastikan nilainya diawali sk-or-.');
        }

        try {
            $consultant->ask(auth()->user(), $validated['message']);

            return redirect()->route('ai-consultant.index');
        } catch (ConnectionException $exception) {
            report($exception);

            return back()
                ->withInput()
                ->with('error', 'OpenRouter tidak merespons dalam batas waktu. Model gratis bisa sedang sibuk; silakan coba lagi.');
        } catch (RequestException $exception) {
            if ($exception->response->status() === 401) {
                $providerMessage = $exception->response->json('error.message');
                $errorMessage = $providerMessage === 'User not found.'
                    ? 'OpenRouter tidak mengenali API key ini (User not found). Buat key baru dari dashboard OpenRouter dan pastikan key masih aktif.'
                    : 'OpenRouter menolak autentikasi. Periksa API key di dashboard OpenRouter dan pastikan key masih aktif.';

                return back()
                    ->withInput()
                    ->with('error', $errorMessage);
            }

            report($exception);

            return back()
                ->withInput()
                ->with('error', 'OpenRouter gagal memproses permintaan. Coba lagi beberapa saat.');
        } catch (\Throwable $exception) {
            report($exception);

            return back()
                ->withInput()
                ->with('error', 'Saran AI gagal dibuat. Periksa koneksi atau konfigurasi API OpenRouter.');
        }
    }

    public function clear(): RedirectResponse
    {
        auth()->user()->aiChatMessages()->delete();

        return redirect()
            ->route('ai-consultant.index')
            ->with('success', 'Riwayat konsultasi berhasil dibersihkan.');
    }
}
