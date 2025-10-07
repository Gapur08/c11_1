<?php
namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ClientController extends Controller
{
    public function index()
    {
        return response()->json(Client::all());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'location_id' => 'nullable|exists:locations,id',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'avatar' => 'nullable|string|max:255',
            'username' => 'required|string|max:255|unique:clients,username',
            'password' => 'required|string|min:8',
        ]);

        $client = Client::create([
            'uuid' => Str::uuid(),
            'location_id' => $validated['location_id'] ?? null,
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'avatar' => $validated['avatar'] ?? null,
            'username' => $validated['username'],
            'password' => Hash::make($validated['password']),
            'rating' => 0,
            'phone_number_verified' => false,
            'payment_method_verified' => false,
            'total_jobs' => 0,
            'total_spent' => 0,
            'previous_freelancers' => null,
        ]);

        return response()->json([
            'message' => 'Client create successifully.',
            'data' => $client
        ], 201);
    }
    public function update(Request $request, $id)
    {
        $client = Client::find($id);

        if (!$client) {
            return response()->json([
                'message' => 'Client not found.'
            ], 404);
        }

        $validated = $request->validate([
            'location_id' => 'nullable|exists:locations,id',
            'first_name' => 'nullable|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'avatar' => 'nullable|string|max:255',
            'username' => 'nullable|string|max:255|unique:clients,username,' . $client->id,
            'password' => 'nullable|string|min:8',
        ]);

        $client->update([
            'location_id' => $validated['location_id'] ?? $client->location_id,
            'first_name' => $validated['first_name'] ?? $client->first_name,
            'last_name' => $validated['last_name'] ?? $client->last_name,
            'avatar' => $validated['avatar'] ?? $client->avatar,
            'username' => $validated['username'] ?? $client->username,
            'password' => isset($validated['password']) ? Hash::make($validated['password']) : $client->password,
        ]);

        return response()->json([
            'message' => 'Client update successifully.',
            'data' => $client
        ]);
    }


    public function destroy($id)
    {
        $client = Client::find($id);

        if (!$client) {
            return response()->json([
                'message' => 'Client tapylmady.'
            ], 404);
        }

        return response()->json([
            'message' => 'Client 100_bal.'
        ]);
    }

}
