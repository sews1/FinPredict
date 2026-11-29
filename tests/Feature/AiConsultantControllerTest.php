<?php

namespace Tests\Feature;

use App\Models\AiChatMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AiConsultantControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_open_ai_consultant_page(): void
    {
        config()->set('services.openrouter.key', 'sk-or-test-key');
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('ai-consultant.index'));

        $response->assertOk()
            ->assertViewIs('ai-consultant.index')
            ->assertViewHas('isConfigured', true);
    }

    public function test_missing_api_key_returns_error_notification(): void
    {
        config()->set('services.openrouter.key', null);
        $user = User::factory()->create();

        $response = $this->from(route('ai-consultant.index'))
            ->actingAs($user)
            ->post(route('ai-consultant.store'), [
                'message' => 'Evaluasi kondisi keuangan saya.',
            ]);

        $response->assertRedirect(route('ai-consultant.index'))
            ->assertSessionHas('error');
        $this->assertDatabaseCount('ai_chat_messages', 0);
    }

    public function test_ai_reply_is_saved_for_the_authenticated_user(): void
    {
        config()->set('services.openrouter.key', 'sk-or-test-key');
        Http::fake([
            'https://openrouter.ai/api/v1/chat/completions' => Http::response([
                'choices' => [
                    ['message' => ['content' => 'Prioritas Anda adalah menyusun anggaran bulanan.']],
                ],
            ], 200),
        ]);

        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('ai-consultant.store'), [
            'message' => 'Apa prioritas keuangan saya?',
        ]);

        $response->assertRedirect(route('ai-consultant.index'));
        $this->assertDatabaseHas('ai_chat_messages', [
            'user_id' => $user->id,
            'role' => 'assistant',
            'content' => 'Prioritas Anda adalah menyusun anggaran bulanan.',
        ]);
    }

    public function test_ai_connection_failure_returns_a_friendly_error(): void
    {
        config()->set('services.openrouter.key', 'sk-or-test-key');
        Http::fake([
            'https://openrouter.ai/api/v1/chat/completions' => Http::failedConnection(),
        ]);
        $user = User::factory()->create();

        $response = $this->from(route('ai-consultant.index'))
            ->actingAs($user)
            ->post(route('ai-consultant.store'), [
                'message' => 'Bantu saya merancang anggaran.',
            ]);

        $response->assertRedirect(route('ai-consultant.index'))
            ->assertSessionHas('error', 'OpenRouter tidak merespons dalam batas waktu. Model gratis bisa sedang sibuk; silakan coba lagi.');
    }

    public function test_user_can_clear_only_their_chat_history(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        AiChatMessage::create([
            'user_id' => $user->id,
            'role' => 'user',
            'content' => 'Pertanyaan saya',
        ]);
        AiChatMessage::create([
            'user_id' => $otherUser->id,
            'role' => 'user',
            'content' => 'Pertanyaan pengguna lain',
        ]);

        $response = $this->actingAs($user)->delete(route('ai-consultant.clear'));

        $response->assertRedirect(route('ai-consultant.index'))
            ->assertSessionHas('success');
        $this->assertDatabaseMissing('ai_chat_messages', [
            'user_id' => $user->id,
        ]);
        $this->assertDatabaseHas('ai_chat_messages', [
            'user_id' => $otherUser->id,
        ]);
    }
}
