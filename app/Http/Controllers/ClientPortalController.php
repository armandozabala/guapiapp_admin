<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class ClientPortalController extends Controller
{
    public function show(Request $request, string $token): \Illuminate\View\View
    {
        $client = Client::where('portal_token', $token)
            ->where('active', true)
            ->firstOrFail();

        return view('portal.booking', compact('client'));
    }
}
