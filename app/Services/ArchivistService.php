<?php

namespace App\Services;

use App\Ai\Agents\ThreeEyedRaven;
use Exception;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ArchivistService
{
    private const MAX_RETRIES = 3;

    private const INITIAL_DELAY_MS = 1000;

    private const CIRCUIT_FAILURE_THRESHOLD = 3;

    private const CIRCUIT_RECOVERY_SECONDS = 60;

    private int $failureCount = 0;

    private ?int $circuitOpenedAt = null;

    private string $defaultProvider;

    private array $providers;

    public function __construct()
    {
        $this->defaultProvider = config('ai.default', 'gemini');
        $this->providers = config('ai.providers', []);
    }

    public function query(string $prompt, array $historyMessages): array
    {
        if ($this->isCircuitOpen()) {
            return $this->getCircuitOpenResponse();
        }

        $lastException = null;

        for ($attempt = 1; $attempt <= self::MAX_RETRIES; $attempt++) {
            try {
                $result = $this->makeAiCall($prompt, $historyMessages);
                $this->recordSuccess();

                return $result;
            } catch (Exception $e) {
                $lastException = $e;
                $this->recordFailure();

                Log::warning('Archivist AI attempt failed', [
                    'attempt' => $attempt,
                    'max_retries' => self::MAX_RETRIES,
                    'error' => $e->getMessage(),
                ]);

                if ($this->isRetryableError($e)) {
                    if ($attempt < self::MAX_RETRIES) {
                        $delay = self::INITIAL_DELAY_MS * (2 ** ($attempt - 1)) / 1000;
                        usleep((int) ($delay * 1000000));
                    }

                    continue;
                }

                break;
            }
        }

        return $this->getErrorResponse($lastException);
    }

    private function makeAiCall(string $prompt, array $historyMessages): array
    {
        $agent = ThreeEyedRaven::withMessages($historyMessages);
        $response = $agent->prompt($prompt);

        return [
            'success' => true,
            'response' => $response->structured['response'] ?? '',
            'confirmation_required' => $response->structured['confirmation_required'] ?? false,
            'house_changed' => $this->detectHouseChange($response->structured['response'] ?? ''),
        ];
    }

    private function detectHouseChange(string $response): bool
    {
        return Str::contains($response, ['created', 'updated', 'deleted', 'fallen', 'records updated']);
    }

    private function isRetryableError(Exception $e): bool
    {
        $message = strtolower($e->getMessage());

        $retryablePatterns = [
            'timeout',
            'connection',
            'network',
            'temporary',
            '500',
            '502',
            '503',
            '504',
            'rate limit',
            '429',
            'quota',
        ];

        foreach ($retryablePatterns as $pattern) {
            if (str_contains($message, $pattern)) {
                return $pattern !== 'quota';
            }
        }

        return false;
    }

    private function isCircuitOpen(): bool
    {
        if ($this->circuitOpenedAt === null) {
            return false;
        }

        if (time() - $this->circuitOpenedAt >= self::CIRCUIT_RECOVERY_SECONDS) {
            $this->resetCircuit();

            return false;
        }

        return true;
    }

    private function recordSuccess(): void
    {
        $this->failureCount = 0;
    }

    private function recordFailure(): void
    {
        $this->failureCount++;

        if ($this->failureCount >= self::CIRCUIT_FAILURE_THRESHOLD) {
            $this->circuitOpenedAt = time();
            Log::error('Archivist circuit breaker opened', [
                'failures' => $this->failureCount,
            ]);
        }
    }

    private function resetCircuit(): void
    {
        $this->failureCount = 0;
        $this->circuitOpenedAt = null;
        Log::info('Archivist circuit breaker reset');
    }

    private function getCircuitOpenResponse(): array
    {
        Log::warning('Archivist API call blocked - circuit open');

        return [
            'success' => false,
            'error' => 'The Archives are temporarily sealed. Please consult them again in a few moments.',
            'is_circuit_open' => true,
        ];
    }

    private function getErrorResponse(?Exception $e): array
    {
        Log::error('Archivist AI completely failed', [
            'error' => $e?->getMessage(),
            'attempts' => self::MAX_RETRIES,
        ]);

        return [
            'success' => false,
            'error' => 'The Archivist cannot see the records at this time. Please try again later.',
        ];
    }

    public function getFailureCount(): int
    {
        return $this->failureCount;
    }

    public function isCircuitBroken(): bool
    {
        return $this->circuitOpenedAt !== null;
    }
}
