<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\BizzSmartApi;

class ContactsController extends Controller
{
    protected BizzSmartApi $api;

    public function __construct(BizzSmartApi $api)
    {
        $this->api = $api;
    }

    protected function getTokenOrRedirect()
    {
        $token = session('bizzsmart_token');
        if (! $token) {
            return null;
        }
        return $token;
    }

    public function index()
    {
        $token = $this->getTokenOrRedirect();
        if (! $token) return redirect()->route('login');

        $userRes = $this->api->getLoggedUser($token);
        $user = $userRes['data']['user_data'] ?? ($userRes['data'] ?? null);
        $currentLocation = $user['user_locations'][0]['id'] ?? 1;

        $contactsRes = $this->api->getContacts($token, $currentLocation);
        $contacts = $contactsRes['data']['contacts'] ?? ($contactsRes['data'] ?? []);

        return view('app.contacts', compact('contacts'));
    }

    public function store(Request $request)
    {
        $token = $this->getTokenOrRedirect();
        if (! $token) return redirect()->route('login');

        $request->validate([
            'name' => 'required|string',
            'type' => 'required|string',
            'phone' => 'required',
            'location_id' => 'required|integer',
        ]);

        $res = $this->api->createContact($token, $request->only(['name','type','location_id','phone','email','address','bank_name','account_name','account_number','bank_branch','opening_balance','note']));

        if (isset($res['success']) && $res['success']) {
            return redirect()->route('contacts')->with('success', 'Contact created successfully.');
        }

        return redirect()->route('contacts')->with('error', $res['message'] ?? 'Unable to create contact');
    }

    public function update(Request $request, $id)
    {
        $token = $this->getTokenOrRedirect();
        if (! $token) return redirect()->route('login');

        $res = $this->api->editContact($token, (int)$id, $request->all());

        if (isset($res['success']) && $res['success']) {
            return redirect()->route('contacts')->with('success', 'Contact updated successfully.');
        }

        return redirect()->route('contacts')->with('error', $res['message'] ?? 'Unable to update contact');
    }

    public function destroy($id, $current_location)
    {
        $token = $this->getTokenOrRedirect();
        if (! $token) return redirect()->route('login');

        $res = $this->api->destroyContact($token, (int)$id, (int)$current_location);

        if (isset($res['success']) && $res['success']) {
            return redirect()->route('contacts')->with('success', 'Contact deleted successfully.');
        }

        return redirect()->route('contacts')->with('error', $res['message'] ?? 'Unable to delete contact');
    }
}
