<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    // public function index(Request $request)
    // {
    //     if (view()->exists($request->path())) {
    //         return view($request->path());
    //     } else {
    //         abort(404);
    //     }
    // }

    public function index()
    {
        $user = Auth::user();

        return view('dashboard.index', compact('user'));
    }
}
