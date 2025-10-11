<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function spa(Request $request)
    {
        $user = Auth::user();        
        if (view()->exists($request->path())) {
            return view($request->path(), compact('user'));
        } else {
            abort(404);
        }
    }

    public function index()
    {
        $user = Auth::user();
        return view('dashboard.index', compact('user'));
    }
}
