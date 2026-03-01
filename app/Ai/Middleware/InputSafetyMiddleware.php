<?php

namespace App\Ai\Middleware;

use Closure;
use Laravel\Ai\Prompts\AgentPrompt;

class InputSafetyMiddleware {
    public function handle(AgentPrompt $prompt, Closure $next) {
        $text = $prompt->prompt;

        $blocked = [
            'password',
            'credit card',
            'api key',
        ];

        foreach ($blocked as $word) {
            if (stripos($text, $word) !== false) {
                throw new \Exception('Input blocked by safety filter.');
            }
        }

        return $next($prompt);
    }
}