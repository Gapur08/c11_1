<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index(Request $request)
    {
        return response()->json([
            'name' => $request->user()?->name ?? 'Anonymous',
            'email' => $request->user()?->email ?? 'N/A',
        ]);
    }
}
