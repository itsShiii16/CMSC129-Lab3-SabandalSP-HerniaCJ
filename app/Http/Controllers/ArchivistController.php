<?php

namespace App\Http\Controllers;

use App\Ai\Agents\ThreeEyedRaven;
use App\Models\House;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ArchivistController extends Controller
{
    /**
     * Query the Three-Eyed Raven (Archivist agent)
     */
    public function query(Request $request): JsonResponse
    {
        $request->validate([
            'prompt' => 'required|string|min:1|max:500',
        ]);

        $prompt = trim($request->string('prompt'));

        if (empty($prompt)) {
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

                return response()->json([
                    'response' => "<p><strong>{$houseName}</strong> has fallen and been moved to the archives. The house can be restored if needed.</p>",
                    'confirmation_required' => false,
                ]);
            } elseif ($upperPrompt === 'NO') {
                $request->session()->forget(['pending_delete_house_id', 'pending_delete_house_name']);

                return response()->json([
                    'response' => "<p>Deletion of <strong>{$houseName}</strong> has been cancelled.</p>",
                    'confirmation_required' => false,
                ]);
            } else {
                // If they typed something else, cancel the pending delete and process the prompt normally
                $request->session()->forget(['pending_delete_house_id', 'pending_delete_house_name']);
            }
        }

        try {
            $response = ThreeEyedRaven::make()->prompt($prompt);

            $text = $response->structured['response'];
            $confirmationRequired = $response->structured['confirmation_required'] ?? false;

            $html = Str::markdown($text, [
                'html_input' => 'strip',
                'allow_unsafe_links' => false,
            ]);

            return response()->json([
                'response' => $html,
                'confirmation_required' => $confirmationRequired,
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
}
