<?php

namespace App\Http\Middleware;

use App\Models\AiUsage;
use Closure;
use Illuminate\Http\Request;

class EnforeAiBudget
{
    /**
     * Handle the incoming prompt.
     */
    public function handle(Request $request, Closure $next)
    {
        $teamId = $request->user()?->current_team_id;

        if (!$teamId) {
            return $next($request);
        }

        $tokensToday = AiUsage::query()
            ->where('team_id', $teamId)
            ->whereDate('created_at', now()->toDateString())
            ->sum('total_tokens');
        
        if ($tokensToday >= config('ai.daily_team_token_budget')) {
            return response()->json([
                'message' => 'Daily AI token budget reached.'
            ], 429);
        }

        return $next($request);
    }
}
