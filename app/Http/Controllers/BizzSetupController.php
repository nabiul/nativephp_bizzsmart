<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\BizzSmartApi;
use Illuminate\Support\Facades\Log;

class BizzSetupController extends Controller
{
    protected BizzSmartApi $api;

    public function __construct(BizzSmartApi $api)
    {
        $this->api = $api;
    }

    public function registerApp(Request $request)
    {
        $attributes = [
            'app_api_key' => 'App API Key',
            'app_api_url' => 'App API URL',
        ];

        // If PHP did not populate request inputs (e.g. multipart not parsed), attempt to parse raw body
        if (empty($request->all())) {
            $raw = (string) $request->getContent();
            if (!empty($raw)) {
                // Try JSON
                $parsed = json_decode($raw, true);
                if (is_array($parsed) && count($parsed)) {
                    $request->merge($parsed);
                    Log::info('Merged JSON from raw request body into request inputs for registration.', ['snippet' => substr($raw, 0, 300)]);
                } else {
                    // Try urlencoded
                    parse_str($raw, $parsedStr);
                    if (!empty($parsedStr)) {
                        $request->merge($parsedStr);
                        Log::info('Merged urlencoded data from raw request body into request inputs for registration.', ['snippet' => substr($raw, 0, 300)]);
                    } else {
                        // Try naive multipart/form-data extraction
                        if (preg_match_all('/name="([^\"]+)"\r?\n\r?\n(.*?)\r?\n(?=--)/s', $raw, $matches, PREG_SET_ORDER)) {
                            $extracted = [];
                            foreach ($matches as $m) {
                                $extracted[$m[1]] = $m[2];
                            }
                            if (!empty($extracted)) {
                                $request->merge($extracted);
                                Log::info('Merged multipart fields from raw request body into request inputs for registration.', ['fields' => array_keys($extracted)]);
                            }
                        }
                    }
                }
            }
        }

        try {
            $data = $request->validate([
                'app_api_key' => 'required|string',
                'app_api_url' => 'required|url',
            ], [], $attributes);
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Mask any sensitive values before returning/logging
            $received = $request->all();
            if (isset($received['app_api_key'])) {
                $k = (string) $received['app_api_key'];
                $received['app_api_key'] = strlen($k) > 4 ? substr($k, 0, 2) . str_repeat('*', max(0, strlen($k) - 4)) . substr($k, -2) : str_repeat('*', strlen($k));
            }

            Log::warning('Registration validation failed', [
                'errors' => $e->errors(),
                'received' => $received,
                'content_length' => strlen((string) $request->getContent()),
                'headers' => $request->headers->all(),
            ]);

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'errors' => $e->errors(),
                'received' => $received,
            ], 422);
        }

        $appApiKey = trim($data['app_api_key']);
        $appApiUrl = rtrim(trim($data['app_api_url']), '/');

        // Normalize base: if contains /api/ then strip from there, otherwise keep full
        if (preg_match('#/api/#i', $appApiUrl)) {
            $base = preg_replace('#/api/.*$#i', '', $appApiUrl);
        } else {
            $base = $appApiUrl;
        }

        // Log attempt (mask key for safety)
        try {
            $maskedKey = strlen($appApiKey) > 8 ? substr($appApiKey, 0, 4) . str_repeat('*', max(0, strlen($appApiKey) - 8)) . substr($appApiKey, -4) : str_repeat('*', strlen($appApiKey));
        } catch (\Throwable $e) {
            $maskedKey = '***';
        }
        Log::info('Attempting BizzSmart app registration', ['app_api_url' => $appApiUrl, 'app_api_key_masked' => $maskedKey]);

        // Attempt registration against provided URL
        try {
            $res = $this->api->registerApp([
                'app_api_key' => $appApiKey,
                'app_api_url' => $appApiUrl,
            ]);

            Log::info('BizzSmart register response', ['response' => $res]);
            // If the API returned a connectivity error wrapper from service, return as gateway error
            if (is_array($res) && isset($res['success']) && $res['success'] === false && isset($res['message']) && str_starts_with($res['message'], 'Request failed:')) {
                Log::error('Failed to contact BizzSmart API during registration', ['message' => $res['message']]);
                return response()->json(['success' => false, 'message' => $res['message'], 'data' => $res], 502);
            }
        } catch (\Throwable $e) {
            Log::error('App registration failed: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Request failed: ' . $e->getMessage()], 500);
        }

        // If response indicates success, persist env values
        $success = false;
        if (is_array($res)) {
            if (isset($res['success']) && $res['success'] === true) {
                $success = true;
            } elseif (isset($res['status']) && in_array($res['status'], [200,201,202])) {
                $success = true;
            }
        }

        if ($success) {
            // Persist keys to .env
            try {
                $this->setEnvValues([
                    'BIZSMART_APP_API_KEY' => $appApiKey,
                    'BIZSMART_API_BASE' => $base,
                ]);
            } catch (\Throwable $e) {
                Log::error('Failed to write .env for BizzSmart registration: ' . $e->getMessage());
                // Not fatal - still return success for registration but warn user
                return response()->json([
                    'success' => true,
                    'message' => ($res['message'] ?? 'App registered successfully.') . ' (Failed to persist settings to .env: ' . $e->getMessage() . ')',
                    'data' => $res['data'] ?? null,
                    'persisted' => false,
                    'persist_error' => $e->getMessage(),
                ], 200);
            }

            Log::info('App registered successfully', ['api_base' => $base]);

            return response()->json([
                'success' => true,
                'message' => $res['message'] ?? 'App registered successfully.',
                'data' => $res['data'] ?? null,
                'persisted' => true,
            ], 200);
        }

        // Not successful: return errors and messages from API
        $message = 'Registration failed.';
        if (is_array($res)) {
            if (isset($res['message'])) {
                $message = $res['message'];
            } elseif (isset($res['data']['message'])) {
                $message = $res['data']['message'];
            }
        }

        Log::warning('App registration did not succeed', ['message' => $message, 'response' => $res]);

        return response()->json(['success' => false, 'message' => $message, 'data' => $res, 'persisted' => false], 422);
    }

    protected function setEnvValues(array $values)
    {
        $envPath = base_path('.env');
        if (! file_exists($envPath)) {
            throw new \RuntimeException('.env file not found.');
        }

        $content = file_get_contents($envPath);
        foreach ($values as $key => $value) {
            $safe = str_replace('"', '\\"', $value);
            $pattern = "/^{$key}=.*$/m";
            $replacement = "{$key}=\"{$safe}\"";

            if (preg_match($pattern, $content)) {
                $content = preg_replace($pattern, $replacement, $content);
            } else {
                $content .= PHP_EOL . $replacement;
            }

            // update runtime shortly
            putenv("{$key}={$value}");
            $_ENV[$key] = $value;
            $_SERVER[$key] = $value;
        }

        file_put_contents($envPath, $content);

        // Clear config cache if present to ensure new env is used
        if (class_exists(\Illuminate\Support\Facades\Artisan::class)) {
            try {
                \Illuminate\Support\Facades\Artisan::call('config:clear');
            } catch (\Throwable $e) {
                // ignore
            }
        }

        return true;
    }
}
