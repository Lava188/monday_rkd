<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class RecaptchaService
{
    /**
     * Verify reCAPTCHA token
     *
     * @param string $token
     * @return array{success: bool, score: float|null, error: string|null}
     */
    public function verify(string $token): array
    {
        $secretKey = config('services.recaptcha.secret_key');
        $response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
            'secret' => $secretKey,
            'response' => $token,
            'remoteip' => request()->ip(),
        ]);

        $result = $response->json();

        Log::info('reCAPTCHA verification', [
            'success' => $result['success'] ?? false,
            'score' => $result['score'] ?? null,
            'action' => $result['action'] ?? null,
        ]);

        return [
            'success' => $result['success'] ?? false,
            'score' => $result['score'] ?? null,
            'error' => $result['error-codes'][0] ?? null,
        ];
    }

    /**
     * Check if score meets minimum threshold
     *
     * @param float|null $score
     * @param float $minScore
     * @return bool
     */
    public function isScoreValid(?float $score, float $minScore = 0.5): bool
    {
        return $score !== null && $score >= $minScore;
    }
}
