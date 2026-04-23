<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function test()
    {
        return response()->json([
            'message' => 'User service is working'
        ]);
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        return response()->json([
            'user' => $user
        ], 201);
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (!$user || !Hash::check($validated['password'], $user['password']))
            {
                return response()->json([
                    'message' => 'Invalid password or user'
                    ], 401);
            }

        $token = $user->createToken('api-token')->plainTextToken;
        
        return response()->json([
            'user' => $user,
            'token' => $token
        ]);
    }

    public function getUsers(Int $id)
    {
        $user = User::find($id);

        if (!$user)
            {
                return response()->json([
                    'message' => 'User not found'
                ], 404);
            }

        return response()->json([
            'user' => $user
        ]);
    }

    public function me(Request $request)
    {
        $user = $request->user();

        if (!$user)
        {
            return response()->json([
                'message' => 'User not found'
            ], 404);
        }

        return response()->json($user);
    }
}
