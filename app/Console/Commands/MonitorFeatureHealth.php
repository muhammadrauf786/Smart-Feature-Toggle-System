<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\FeatureFlag;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Cache;
use OpenAI;

class MonitorFeatureHealth extends Command
{
    protected $signature = 'feature:monitor';
    protected $description = 'Monitors laravel.log and uses AI to disable features causing exceptions.';

    public function handle()
    {
        $logPath = storage_path('logs/laravel.log');
        
        if (!File::exists($logPath)) {
            $this->info("No log file found.");
            return 0;
        }

        // Grab the last 5000 characters of the log file
        $fileSize = File::size($logPath);
        $readSize = min($fileSize, 5000);
        
        $fp = fopen($logPath, 'r');
        fseek($fp, -$readSize, SEEK_END);
        $logTail = fread($fp, $readSize);
        fclose($fp);

        if (strpos($logTail, 'Exception') === false && strpos($logTail, 'Error') === false) {
            $this->info("No recent errors detected.");
            return 0;
        }

        $activeFeatures = FeatureFlag::where('is_enabled', true)->pluck('name')->toArray();
        
        if (empty($activeFeatures)) {
            $this->info("No active features to monitor.");
            return 0;
        }

        $this->info("Analyzing logs for features: " . implode(', ', $activeFeatures));

        try {
            $client = OpenAI::client(env('OPENAI_API_KEY', 'mock'));
            
            $prompt = "You are a DevOps AI. Analyze the following error log. " .
                      "Does the error seem directly caused by any of these active feature flags: " . json_encode($activeFeatures) . "? " .
                      "Return a JSON object: {\"disable\": true/false, \"feature_to_disable\": \"feature_name\" or null, \"reason\": \"string\"}.\n\n" .
                      "Log:\n" . $logTail;

            if (env('OPENAI_API_KEY', 'mock') === 'mock') {
                $response = ['disable' => false, 'feature_to_disable' => null, 'reason' => 'Mock mode'];
            } else {
                $result = $client->chat()->create([
                    'model' => 'gpt-3.5-turbo',
                    'messages' => [['role' => 'user', 'content' => $prompt]],
                    'response_format' => ['type' => 'json_object']
                ]);
                
                $response = json_decode($result->choices[0]->message->content, true);
            }

            if ($response['disable'] && $response['feature_to_disable']) {
                $feature = $response['feature_to_disable'];
                $flag = FeatureFlag::where('name', $feature)->first();
                if ($flag) {
                    $flag->update(['is_enabled' => false]);
                    Cache::forget("feature_flag_{$feature}"); // Invalidate cache immediately
                    
                    $this->error("KILL SWITCH ACTIVATED for '{$feature}'. Reason: " . $response['reason']);
                }
            } else {
                $this->info("Log analysis clear. No kill switch triggered.");
            }

        } catch (\Exception $e) {
            $this->error("Monitor failed: " . $e->getMessage());
        }
        
        return 0;
    }
}
