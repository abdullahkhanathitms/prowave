<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\View\View;

class ClientController extends Controller
{
    public function index(): View
    {
        $clients = Client::query()
            ->with(['projects' => fn ($q) => $q->published()->with('category')->ordered()])
            ->ordered()
            ->get();

        return view('clients.index', compact('clients'));
    }
}
