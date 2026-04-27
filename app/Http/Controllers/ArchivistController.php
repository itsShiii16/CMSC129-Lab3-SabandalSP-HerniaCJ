<?php

namespace App\Http\Controllers;

use App\Ai\Agents\ThreeEyedRaven;
use App\Ai\Tools\CreateHouseTool;
use App\Models\AgentConversation;
use App\Models\AgentConversationMessage;
use App\Models\House;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Laravel\Ai\Messages\UserMessage;

class ArchivistController extends Controller
{
    private const MAX_CONTEXT_MESSAGES = 10;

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

        // Basic prompt injection sanitization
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

        // Load or create conversation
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

        // Get conversation history for context
        $historyMessages = $conversation->messages()
            ->latest()
            ->limit(self::MAX_CONTEXT_MESSAGES)
            ->get()
            ->reverse()
            ->map(fn ($msg) => new UserMessage($msg->content))
            ->all();

        // Check for pending deletion confirmation
        if ($request->session()->has('pending_delete_house_id')) {
            $houseId = $request->session()->get('pending_delete_house_id');
            $houseName = $request->session()->get('pending_delete_house_name');

            $upperPrompt = strtoupper($prompt);

            if ($upperPrompt === 'YES') {
                $house = House::find($houseId);
                if ($house) {
                    $house->delete();
                }
                $request->session()->forget(['pending_delete_house_id', 'pending_delete_house_name']);

                // Save user confirmation message
                AgentConversationMessage::create([
                    'conversation_id' => $conversation->id,
                    'user_id' => $user?->id,
                    'role' => 'user',
                    'content' => $prompt,
                    'agent' => 'three_eyed_raven',
                ]);

                // Save AI response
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
            } elseif ($upperPrompt === 'NO') {
                $request->session()->forget(['pending_delete_house_id', 'pending_delete_house_name']);

                // Save user cancellation message
                AgentConversationMessage::create([
                    'conversation_id' => $conversation->id,
                    'user_id' => $user?->id,
                    'role' => 'user',
                    'content' => $prompt,
                    'agent' => 'three_eyed_raven',
                ]);

                // Save AI response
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

            // If they typed something else, cancel the pending delete and process normally
            $request->session()->forget(['pending_delete_house_id', 'pending_delete_house_name']);
        }

        try {
            // Create agent with conversation history
            $agent = ThreeEyedRaven::withMessages($historyMessages);
            $response = $agent->prompt($prompt);

            $text = $response->structured['response'];
            $confirmationRequired = $response->structured['confirmation_required'] ?? false;

            $houseId = CreateHouseTool::$lastCreatedHouseId;
            $houseChanged = $houseId > 0;

            if ($houseId && $user) {
                if (! $user->houses()->where('houses.id', $houseId)->exists()) {
                    $user->houses()->attach($houseId, ['unlocked_at' => now()]);
                }
                CreateHouseTool::$lastCreatedHouseId = null;
            }

            // Save user message
            AgentConversationMessage::create([
                'conversation_id' => $conversation->id,
                'user_id' => $user?->id,
                'role' => 'user',
                'content' => $prompt,
                'agent' => 'three_eyed_raven',
            ]);

            // Save AI response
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
        } catch (\Exception $e) {
            Log::error('Archivist AI Error: '.$e->getMessage(), [
                'prompt' => $prompt,
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'error' => 'Something went wrong while consulting the Three-Eyed Raven. Please try again.',
            ], 500);
        }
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
