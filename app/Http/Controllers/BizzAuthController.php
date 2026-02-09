<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\BizzSmartApi;

class BizzAuthController extends Controller
{
    protected BizzSmartApi $api;

    public function __construct(BizzSmartApi $api)
    {
        $this->api = $api;
    }

    public function showLogin()
    {
        return view('app.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string|min:6',
        ]);

        $username = $request->input('username');
        $password = $request->input('password');

        $token = $this->api->token($username, $password, 'Web - ' . $request->ip());

        if (! $token) {
            return back()->withInput()->with('error', 'Invalid credentials or API error.');
        }

        // Save token in session for API calls
        $request->session()->put('bizzsmart_token', $token);
        $request->session()->put('bizzsmart_token_created_at', now()->toDateTimeString());

        // Fetch logged user data and save in session if available
        $userRes = $this->api->getLoggedUser($token);
        if (isset($userRes['success']) && $userRes['success'] === true) {
            $user = $userRes['data']['user_data'] ?? $userRes['data'];
            $request->session()->put('bizzsmart_user', $user);
        }

        return redirect()->intended('/app/dashboard')->with('success', 'Logged in successfully.');
    }

    public function logout(Request $request)
    {
        $token = $request->session()->get('bizzsmart_token');
        if ($token) {
            try {
                $this->api->logout($token);
            } catch (\Throwable $e) {
                // ignore
            }
        }

        $request->session()->forget('bizzsmart_token');
        $request->session()->forget('bizzsmart_user');

        return redirect()->route('login')->with('success', 'Logged out successfully.');
    }
}
