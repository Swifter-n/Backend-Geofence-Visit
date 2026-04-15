<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SolofleetApiService
{
    protected string $apiUrl;
    protected string $username;
    protected string $password;
    protected int $timeout;

    public function __construct()
    {
        $this->apiUrl = config('services.solofleet.api_url');
        $this->username = config('services.solofleet.username');
        $this->password = config('services.solofleet.password');
        $this->timeout = config('services.solofleet.timeout', 30);
    }

    /**
     * Fetch vehicle data from Solofleet API
     */
    public function fetchVehicleData(): array
    {
        $startTime = microtime(true);

        try {
            Log::info('Starting API fetch from Solofleet', [
                'url' => $this->apiUrl,
                'username' => $this->username,
            ]);

            $response = Http::timeout($this->timeout)->get($this->apiUrl, [
                'username' => $this->username,
                'password' => $this->password,
                'type' => 'json',
            ]);

            $executionTime = microtime(true) - $startTime;

            if ($response->successful()) {
                $data = $response->json();

                if (!is_array($data)) {
                    Log::error('API response is not an array', [
                        'response' => $response->body(),
                    ]);
                    return [];
                }

                Log::info('Solofleet API fetch successful', [
                    'vehicle_count' => count($data),
                    'execution_time' => round($executionTime, 3) . 's',
                ]);

                return $data;
            }

            Log::error('Solofleet API fetch failed', [
                'status' => $response->status(),
                'body' => $response->body(),
                'execution_time' => round($executionTime, 3) . 's',
            ]);

            return [];
        } catch (\Exception $e) {
            $executionTime = microtime(true) - $startTime;

            Log::error('Solofleet API exception', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'execution_time' => round($executionTime, 3) . 's',
            ]);

            return [];
        }
    }

    /**
     * Test API connection
     */
    public function testConnection(): array
    {
        $startTime = microtime(true);

        try {
            $response = Http::timeout(10)->get($this->apiUrl, [
                'username' => $this->username,
                'password' => $this->password,
                'type' => 'json',
            ]);

            $executionTime = microtime(true) - $startTime;

            return [
                'success' => $response->successful(),
                'status_code' => $response->status(),
                'execution_time' => round($executionTime, 3),
                'message' => $response->successful() 
                    ? 'Connection successful' 
                    : 'Connection failed',
                'data_count' => $response->successful() 
                    ? count($response->json()) 
                    : 0,
            ];
        } catch (\Exception $e) {
            $executionTime = microtime(true) - $startTime;

            return [
                'success' => false,
                'status_code' => 0,
                'execution_time' => round($executionTime, 3),
                'message' => 'Connection error: ' . $e->getMessage(),
                'data_count' => 0,
            ];
        }
    }

    /**
     * Get API configuration
     */
    public function getConfiguration(): array
    {
        return [
            'api_url' => $this->apiUrl,
            'username' => $this->username,
            'timeout' => $this->timeout,
        ];
    }
}
