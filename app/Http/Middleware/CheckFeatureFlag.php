<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use App\Models\FeatureFlag;

class CheckFeatureFlag
{
    public function handle(Request $request, Closure $next, $featureName)
    {
        // Cache the flag status for 5 minutes to prevent database hammering
        $cacheKey = "feature_flag_{$featureName}";
        
        $isEnabled = Cache::remember($cacheKey, now()->addMinutes(5), function () use ($featureName) {
            $flag = FeatureFlag::where('name', $featureName)->first();
            return $flag ? $flag->is_enabled : false;
        });

        if (!$isEnabled) {
            if ($request->expectsJson()) {
                return response()->json(['error' => 'Feature disabled.'], 403);
            }
            abort(403, 'This feature is currently disabled.');
        }

        return $next($request);
    }
}
