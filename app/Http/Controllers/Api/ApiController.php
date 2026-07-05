<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\TenantManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ApiController extends Controller
{
    protected TenantManager $tenantManager;

    public function __construct(TenantManager $tenantManager)
    {
        $this->tenantManager = $tenantManager;
    }

    public function login(Request $request)
    {
        $request->validate([
            'client_code' => 'required|string',
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $client = \App\Models\Client::where('client_code', $request->client_code)->first();

        if (!$client) {
            return response()->json([
                'error' => 'No tenant database matches this client code.'
            ], 404);
        }

        $this->tenantManager->switchToTenant($client);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'error' => 'Invalid email or password.'
            ], 401);
        }

        $tokenResult = $user->createToken('Personal Access Token');

        return response()->json([
            'message' => 'Login successful',
            'token' => $tokenResult->accessToken,
            'client_code' => $client->client_code,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ]
        ]);
    }
    
    public function user(Request $request)
    {
        $user = $request->user();

        return response()->json([
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ],
            'active_tenant' => [
                'connection' => config('database.default'),
                'database' => config('database.connections.tenant.database'),
            ]
        ]);
    }
}
