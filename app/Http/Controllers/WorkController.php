<?php

namespace App\Http\Controllers;

use App\Models\Work;

class WorkController extends Controller
{
    public function index()
    {
        $works = Work::with(['client', 'freelancer'])->get();

        return response()->json($works);
    }
}
