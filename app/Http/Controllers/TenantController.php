<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class TenantController extends Controller
{
    public function index(Request $request): View
    {
        return view('tenant-dashboard', [
            'user' => $request->user(),
        ]);
    }
}
