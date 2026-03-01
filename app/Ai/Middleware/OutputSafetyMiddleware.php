<?php

namespace App\Ai\Middleware;

use Closure;
use Laravel\Ai\Prompts\AgentPrompt;
use Laravel\Ai\Responses\AgentResponse;

class OutputSafetyMiddleware {
    public function handle(AgentPrompt $prompt, Closure $next) {
        $response = $next($prompt);
        $text = (string) $response;

        $blocked = [
            'ssn',
            'phish',
        ];

        foreach ($blocked as $word) {
            if (stripos($text, $word) !== false) {
                return new AgentResponse(
                    $response->invocationId,
                    'Output blocked by safety filter.',
                    $response->usage,
                    $response->meta
                );
            }
        }

        return $response;
    }
}