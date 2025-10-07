<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Freelancer;
use Illuminate\Http\Request;

class FreelancerController extends Controller
{
    public function index()
    {
        return response()->json(Freelancer::all());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $freelancer = Freelancer::create($data);

        return response()->json($freelancer, 201);
    }

    public function update(Request $request, Freelancer $freelancer)
    {
        $data = $request->validate([
            'name' => 'sometimes|required|string|max:255',
        ]);

        $freelancer->update($data);

        return response()->json($freelancer);
    }

    public function destroy(Freelancer $freelancer)
    {
        $freelancer->delete();

        return response()->json(['message' => 'Freelancer deleted.']);
    }
}
