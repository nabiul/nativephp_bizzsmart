<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Http\Client\Response;

class BizzSmartApi
{
    protected string $baseUrl;
    protected array $defaultHeaders = [
        'Accept' => 'application/json',
    ];

    public function __construct()
    {
        $this->baseUrl = rtrim(env('BIZSMART_API_BASE', 'https://demo.bizzsmart.xyz'), '/');

        // If an app API key exists in environment, include it as a default header for API calls
        $appKey = env('BIZSMART_APP_API_KEY');
        if (!empty($appKey)) {
            // Use a standard header name (can be adjusted as needed by the BizzSmart API)
            $this->defaultHeaders['X-App-Api-Key'] = $appKey;
        }
    }

    protected function endpoint(string $path): string
    {
        return $this->baseUrl . '/' . ltrim($path, '/');
    }

    protected function request(string $method, string $path, array $data = [], array $headers = [], bool $withAuth = false, ?string $token = null)
    {
        $headers = array_merge($this->defaultHeaders, $headers);

        $client = Http::withHeaders($headers);

        if ($withAuth && $token) {
            $client = $client->withToken($token);
        }

        $url = $this->endpoint($path);

        try {
            /** @var Response $response */
            $response = match (Str::lower($method)) {
                'post' => $client->asForm()->post($url, $data),
                'put'  => $client->asForm()->put($url, $data),
                'get'  => $client->get($url, $data),
                'delete' => $client->delete($url, $data),
                default => $client->get($url, $data),
            };
        } catch (\Throwable $e) {
            return ['success' => false, 'message' => 'Request failed: ' . $e->getMessage()];
        }

        // Prefer structured JSON responses
        try {
            $bodyJson = $response->json();
        } catch (\Throwable $e) {
            $bodyJson = null;
        }

        if (is_array($bodyJson)) {
            return $bodyJson;
        }

        // If not JSON, try raw body
        try {
            $body = $response->body();
        } catch (\Throwable $e) {
            $body = null;
        }

        return [
            'success' => $response->successful(),
            'status' => method_exists($response, 'status') ? $response->status() : null,
            'data' => is_array($bodyJson) ? $bodyJson : null,
            'message' => $body ?? ($bodyJson['message'] ?? null),
        ];
    }

    public function token(string $username, string $password, string $deviceName = 'Web')
    {
        $res = $this->request('post', '/api/app/v1/token', [
            'username' => $username,
            'password' => $password,
            'device_name' => $deviceName,
        ]);

        if (isset($res['success']) && $res['success'] === true && isset($res['data']['app_api_token'])) {
            return $res['data']['app_api_token'];
        }

        if (isset($res['data']['app_api_token'])) {
            return $res['data']['app_api_token'];
        }

        // Some endpoints return token directly
        if (isset($res['app_api_token'])) {
            return $res['app_api_token'];
        }

        return null;
    }

    public function refreshToken(string $token, string $deviceName = 'Web')
    {
        $res = $this->request('post', '/api/app/v1/refresh-token', ['device_name' => $deviceName], [], true, $token);

        if (isset($res['success']) && $res['success'] === true && isset($res['data']['app_api_token'])) {
            return $res['data']['app_api_token'];
        }

        return null;
    }

    public function logout(string $token)
    {
        return $this->request('get', '/api/app/v1/logout', [], [], true, $token);
    }

    public function getLoggedUser(string $token)
    {
        return $this->request('get', '/api/app/v1/logged-user-data', [], [], true, $token);
    }

    public function getContacts(string $token, int $currentLocation = 1)
    {
        return $this->request('get', '/api/app/v1/contacts', ['current_location' => $currentLocation], [], true, $token);
    }

    public function getItems(string $token, int $currentLocation = 1, array $filters = [])
    {
        $params = array_merge(['current_location' => $currentLocation], $filters);
        return $this->request('get', '/api/app/v1/items', $params, [], true, $token);
    }

    public function createContact(string $token, array $payload)
    {
        return $this->request('post', '/api/app/v1/contact/create', $payload, [], true, $token);
    }

    public function editContact(string $token, int $id, array $payload)
    {
        return $this->request('put', "/api/app/v1/contact/{$id}/edit", $payload, [], true, $token);
    }

    public function destroyContact(string $token, int $id, int $currentLocation = 1)
    {
        return $this->request('delete', "/api/app/v1/contact/{$id}/{$currentLocation}/destroy", [], [], true, $token);
    }

    public function getBanks(string $token, int $currentLocation = 1)
    {
        return $this->request('get', '/api/app/v1/banks', ['current_location' => $currentLocation], [], true, $token);
    }

    public function createBank(string $token, array $payload)
    {
        return $this->request('post', '/api/app/v1/bank/create', $payload, [], true, $token);
    }

    public function editBank(string $token, int $id, array $payload)
    {
        return $this->request('put', "/api/app/v1/bank/{$id}/edit", $payload, [], true, $token);
    }

    public function destroyBank(string $token, int $id, int $currentLocation)
    {
        return $this->request('delete', "/api/app/v1/bank/{$id}/{$currentLocation}/destroy", [], [], true, $token);
    }

    public function createDeposit(string $token, array $payload)
    {
        return $this->request('post', '/api/app/v1/deposit/create', $payload, [], true, $token);
    }

    public function getDeposits(string $token, int $currentLocation = 1)
    {
        return $this->request('get', '/api/app/v1/deposits', ['current_location' => $currentLocation], [], true, $token);
    }

    public function registerApp(array $payload)
    {
        // payload expected: ['app_api_key' => ..., 'app_api_url' => ...]
        // If an app_api_url is provided, attempt to register against that absolute URL directly.
        if (!empty($payload['app_api_url']) && preg_match('#^https?://#i', $payload['app_api_url'])) {
            $url = rtrim($payload['app_api_url'], '/') . '/api/app/v1/register';
            try {
                /** @var Response $response */
                $response = Http::withHeaders($this->defaultHeaders)->asForm()->post($url, $payload);
            } catch (\Throwable $e) {
                return ['success' => false, 'message' => 'Request failed: ' . $e->getMessage()];
            }

            try {
                return $response->json();
            } catch (\Throwable $e) {
                return [
                    'success' => method_exists($response, 'successful') ? $response->successful() : false,
                    'status' => method_exists($response, 'status') ? $response->status() : null,
                    'data' => null,
                    'message' => method_exists($response, 'body') ? $response->body() : null,
                ];
            }
        }

        return $this->request('post', '/api/app/v1/register', $payload);
    }

    // Add other helpers as needed (banks, deposits etc.)
}
