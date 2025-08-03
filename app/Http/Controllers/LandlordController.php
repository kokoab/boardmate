<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class LandlordController extends Controller
{
    public function index(Request $request): View
    {
        return view('landlord-dashboard', [
            'user' => $request->user(),
        ]);
    }
}
