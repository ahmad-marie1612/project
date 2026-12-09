<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function login(Request $request)
    {

        if (Auth::attempt($request->only('number', 'password'))) {
            $user = User::where('number', $request['number'])->first();
            $token = $user->createToken('auth_token')->plainTextToken;
            return response()->json(['message' => 'Login successful', 'token' => $token]);
        } else {
            return response()->json(['message' => 'Login Failed: number or password incorrect'], 401);
        }
    }
    public function register(Request $request)
    {
        $request->validate([
            'number' => 'required|unique:users,number',
            'password' => 'required|min:8',
            'address' => 'required|string',
        ]);

        $user = User::create([
            'number' => $request['number'],
            'password' => bcrypt($request['password']),
            'address' => $request['address'] ?? null,
        ]);

        return response()->json(['message' => 'Register successful']);
    }
}
