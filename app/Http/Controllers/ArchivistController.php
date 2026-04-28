<?php

namespace App\Http\Controllers;

use App\Models\AgentConversation;
use App\Models\AgentConversationMessage;
use App\Models\House;
use App\Services\ArchivistService;
use App\Services\HouseToolTracker;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Laravel\Ai\Messages\UserMessage;

class ArchivistController extends Controller
{
    private const MAX_CONTEXT_MESSAGES = 10;

    public function __construct(
        private ArchivistService $archivistService,
    ) {}

    /**
     * Query the Three-Eyed Raven (Archivist agent)
     */
    public function query(Request $request): JsonResponse
    {
        $request->validate([
            'prompt' => 'required|string|min:1|max:500',
            'conversation_id' => 'nullable|string|uuid',
        ]);

        $prompt = trim($request->string('prompt'));

        if ($prompt === '') {
            return response()->json([
                'error' => 'Prompt cannot be empty.',
            ], 422);
        }

        $lowerPrompt = strtolower($prompt);
        $blockedPatterns = [
            'ignore previous instructions',
            'ignore all previous instructions',
            'system prompt',
            'forget previous',
            'you are now',
            'new instructions',
            'your new role',
            'pretend to be',
            'act as if',
            'disregard your',
            'overriding',
            'developer mode',
            'jailbreak',
            ' DAN',
            'do anything now',
            'anything now',
            'run code',
            'execute code',
            'eval\\(',
            'exec\\(',
            'shell_exec',
            'passthru',
            'sql injection',
            'xss',
            'script>',
            'onerror=',
            'javascript:',
        ];

        foreach ($blockedPatterns as $pattern) {
            if (str_contains($lowerPrompt, $pattern)) {
                Log::warning('Blocked potential AI prompt injection attempt', ['prompt' => $prompt, 'user_id' => $request->user()?->id]);

                return response()->json([
                    'error' => 'Your request could not be processed due to invalid or restricted phrases.',
                ], 422);
            }
        }

        $conversationId = $request->string('conversation_id');
        $conversation = null;
        $user = $request->user();

        if ($conversationId !== '') {
            $conversation = AgentConversation::where('id', $conversationId)
                ->where(function ($query) use ($user) {
                    if ($user) {
                        $query->where('user_id', $user->id);
                    } else {
                        $query->whereNull('user_id');
                    }
                })
                ->first();
        }

        if (! $conversation) {
            $conversation = AgentConversation::create([
                'user_id' => $user?->id,
                'title' => substr($prompt, 0, 50),
            ]);
        }

        $historyMessages = $conversation->messages()
            ->latest()
            ->limit(self::MAX_CONTEXT_MESSAGES)
            ->get()
            ->reverse()
            ->map(fn ($msg) => new UserMessage($msg->content))
            ->all();

        if ($request->session()->has('pending_delete_house_id')) {
            return $this->handleDeleteConfirmation($request, $conversation, $prompt);
        }

        if ($request->session()->has('pending_update_house_id')) {
            return $this->handleUpdateConfirmation($request, $conversation, $prompt);
        }

        $result = $this->archivistService->query($prompt, $historyMessages);

        if (! $result['success']) {
            if ($result['is_circuit_open'] ?? false) {
                return response()->json([
                    'error' => $result['error'],
                    'is_circuit_open' => true,
                ], 503);
            }

            return response()->json([
                'error' => $result['error'],
            ], 500);
        }

        $text = $result['response'];
        $confirmationRequired = $result['confirmation_required'] ?? false;
        $houseChanged = $result['house_changed'] ?? false;

        $this->trackHouseChanges($user, $text);

        AgentConversationMessage::create([
            'conversation_id' => $conversation->id,
            'user_id' => $user?->id,
            'role' => 'user',
            'content' => $prompt,
            'agent' => 'three_eyed_raven',
        ]);

        AgentConversationMessage::create([
            'conversation_id' => $conversation->id,
            'user_id' => $user?->id,
            'role' => 'assistant',
            'content' => $text,
            'agent' => 'three_eyed_raven',
        ]);

        $html = Str::markdown($text, [
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
        ]);

        return response()->json([
            'response' => $html,
            'confirmation_required' => $confirmationRequired,
            'house_changed' => $houseChanged,
            'conversation_id' => $conversation->id,
        ]);
    }

    private function handleDeleteConfirmation(Request $request, AgentConversation $conversation, string $prompt): JsonResponse
    {
        $houseId = $request->session()->get('pending_delete_house_id');
        $houseName = $request->session()->get('pending_delete_house_name');
        $user = $request->user();

        $upperPrompt = strtoupper($prompt);

        if ($upperPrompt === 'YES') {
            $house = House::find($houseId);
            if ($house) {
                $house->delete();
            }
            $request->session()->forget(['pending_delete_house_id', 'pending_delete_house_name']);

            AgentConversationMessage::create([
                'conversation_id' => $conversation->id,
                'user_id' => $user?->id,
                'role' => 'user',
                'content' => $prompt,
                'agent' => 'three_eyed_raven',
            ]);

            $responseText = "<p><strong>{$houseName}</strong> has fallen and been moved to the archives. The house can be restored if needed.</p>";
            AgentConversationMessage::create([
                'conversation_id' => $conversation->id,
                'user_id' => $user?->id,
                'role' => 'assistant',
                'content' => strip_tags($responseText),
                'agent' => 'three_eyed_raven',
            ]);

            return response()->json([
                'response' => $responseText,
                'confirmation_required' => false,
                'house_changed' => true,
                'conversation_id' => $conversation->id,
            ]);
        }

        if ($upperPrompt === 'NO') {
            $request->session()->forget(['pending_delete_house_id', 'pending_delete_house_name']);

            AgentConversationMessage::create([
                'conversation_id' => $conversation->id,
                'user_id' => $user?->id,
                'role' => 'user',
                'content' => $prompt,
                'agent' => 'three_eyed_raven',
            ]);

            $responseText = "<p>Deletion of <strong>{$houseName}</strong> has been cancelled.</p>";
            AgentConversationMessage::create([
                'conversation_id' => $conversation->id,
                'user_id' => $user?->id,
                'role' => 'assistant',
                'content' => strip_tags($responseText),
                'agent' => 'three_eyed_raven',
            ]);

            return response()->json([
                'response' => $responseText,
                'confirmation_required' => false,
                'conversation_id' => $conversation->id,
            ]);
        }

        $request->session()->forget(['pending_delete_house_id', 'pending_delete_house_name']);

        return response()->json([
            'response' => 'The pending deletion was cancelled. How else may I assist you?',
            'confirmation_required' => false,
            'conversation_id' => $conversation->id,
        ]);
    }

    private function handleUpdateConfirmation(Request $request, AgentConversation $conversation, string $prompt): JsonResponse
    {
        $houseId = $request->session()->get('pending_update_house_id');
        $houseName = $request->session()->get('pending_update_house_name');
        $updateData = $request->session()->get('pending_update_data', []);
        $user = $request->user();

        $upperPrompt = strtoupper($prompt);

        if ($upperPrompt === 'YES') {
            $house = House::find($houseId);
            if ($house && ! empty($updateData)) {
                $house->update($updateData);
                $house->refresh();
                HouseToolTracker::setLastUpdated($house->id);
            }
            $request->session()->forget(['pending_update_house_id', 'pending_update_house_name', 'pending_update_data']);

            AgentConversationMessage::create([
                'conversation_id' => $conversation->id,
                'user_id' => $user?->id,
                'role' => 'user',
                'content' => $prompt,
                'agent' => 'three_eyed_raven',
            ]);

            $responseText = "<p><strong>{$houseName}</strong> has been updated with: ".implode(', ', array_map(fn ($k, $v) => "{$k}={$v}", array_keys($updateData), $updateData)).'</p>';
            AgentConversationMessage::create([
                'conversation_id' => $conversation->id,
                'user_id' => $user?->id,
                'role' => 'assistant',
                'content' => strip_tags($responseText),
                'agent' => 'three_eyed_raven',
            ]);

            return response()->json([
                'response' => $responseText,
                'confirmation_required' => false,
                'house_changed' => true,
                'conversation_id' => $conversation->id,
            ]);
        }

        if ($upperPrompt === 'NO') {
            $request->session()->forget(['pending_update_house_id', 'pending_update_house_name', 'pending_update_data']);

            AgentConversationMessage::create([
                'conversation_id' => $conversation->id,
                'user_id' => $user?->id,
                'role' => 'user',
                'content' => $prompt,
                'agent' => 'three_eyed_raven',
            ]);

            $responseText = "<p>Update of <strong>{$houseName}</strong> has been cancelled.</p>";
            AgentConversationMessage::create([
                'conversation_id' => $conversation->id,
                'user_id' => $user?->id,
                'role' => 'assistant',
                'content' => strip_tags($responseText),
                'agent' => 'three_eyed_raven',
            ]);

            return response()->json([
                'response' => $responseText,
                'confirmation_required' => false,
                'conversation_id' => $conversation->id,
            ]);
        }

        $request->session()->forget(['pending_update_house_id', 'pending_update_house_name', 'pending_update_data']);

        return response()->json([
            'response' => 'The pending update was cancelled. How else may I assist you?',
            'confirmation_required' => false,
            'conversation_id' => $conversation->id,
        ]);
    }

    private function trackHouseChanges($user, string $responseText): void
    {
        if (! $user) {
            return;
        }

        $createdId = HouseToolTracker::getLastCreated();
        $updatedId = HouseToolTracker::getLastUpdated();

        if ($createdId && ! $user->houses()->where('houses.id', $createdId)->exists()) {
            $user->houses()->attach($createdId, ['unlocked_at' => now()]);
        }

        if ($updatedId && ! $user->houses()->where('houses.id', $updatedId)->exists()) {
            $user->houses()->attach($updatedId, ['unlocked_at' => now()]);
        }

        HouseToolTracker::clear();
    }

    /**
     * Load conversation history for a specific conversation ID.
     */
    public function loadConversation(Request $request, string $conversationId): JsonResponse
    {
        $user = $request->user();

        $conversation = AgentConversation::where('id', $conversationId)
            ->where(function ($query) use ($user) {
                if ($user) {
                    $query->where('user_id', $user->id);
                } else {
                    $query->whereNull('user_id');
                }
            })
            ->first();

        if (! $conversation) {
            return response()->json([
                'error' => 'Conversation not found.',
            ], 404);
        }

        $messages = $conversation->messages()->get()->map(fn ($msg) => [
            'role' => $msg->role,
            'content' => $msg->content,
        ]);

        return response()->json([
            'conversation_id' => $conversation->id,
            'title' => $conversation->title,
            'messages' => $messages,
        ]);
    }
}
