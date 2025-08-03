<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class AdminController extends Controller
{
    public function index(Request $request): View
    {
        return view('admin-dashboard', [
            'user' => $request->user(),
        ]);
    }
}
