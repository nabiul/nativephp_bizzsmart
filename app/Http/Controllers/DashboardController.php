<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\BizzSmartApi;

class DashboardController extends Controller
{
    protected BizzSmartApi $api;

    public function __construct(BizzSmartApi $api)
    {
        $this->api = $api;
    }

    public function index(Request $request)
    {
        $token = $request->session()->get('bizzsmart_token');
        if (! $token) {
            return redirect()->route('login');
        }

        $userRes = $this->api->getLoggedUser($token);
        $user = $userRes['data']['user_data'] ?? ($userRes['data'] ?? null);

        $contactsRes = $this->api->getContacts($token, $user['user_locations'][0]['id'] ?? 1);
        $contacts = $contactsRes['data']['contacts'] ?? ($contactsRes['data'] ?? []);

        $itemsRes = $this->api->getItems($token, $user['user_locations'][0]['id'] ?? 1);
        $items = $itemsRes['data']['items'] ?? ($itemsRes['data'] ?? []);

        // Provide summary counts with fallbacks
        $counts = [
            'orders_today' => isset($contacts) ? count($contacts) : 0,
            'employees' => 18, // placeholder until we implement users API
            'revenue' => '$' . number_format(2500, 0),
        ];

        return view('app.dashboard', compact('user', 'contacts', 'items', 'counts'));
    }
}
