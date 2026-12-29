<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function language(Request $request)
    {
        $lang = $request->validate([
            'lang' => 'required|string|in:ar,en',
        ])['lang'];

        return response()->json(['lang' => $lang]);
    }
    public function login(Request $request)
    {
        // $lang = 'an';
        if (Auth::attempt($request->only('phone', 'password'))) {
            $user = User::where('phone', $request['phone'])->first();
            $token = $user->createToken('auth_token')->plainTextToken;
            return response()->json(['message' => ($request['lang'] === 'an') ? 'Login successful' : 'تسجيل الدخول ناجح', 'token' => $token]);
        } else {
            return response()->json(['message' => ($request['lang'] === 'an') ? 'Login Failed: phone or password incorrect' : 'فشل تسجيل الدخول اسم المستخدم او كلمة السر خطا'], 401);
        }
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'phone' => 'required|unique:users,phone',
            'password' => 'required|min:8',
            'address' => 'required|string',
        ]);
        // $lang = $request['lang'];

        $user = User::create([
            'name' => $request['name'],
            'phone' => $request['phone'],
            'password' => bcrypt($request['password']),
            'address' => $request['address'] ?? null,
        ]);

        $order = Order::create([
            'user_id' => $user->id,
            'status' => 'not pinned',
            'payment_status' => 'unpaid',
            'delivery_address' => $user->address ?? null,
            'payment_info' => null,
            'total_price' => 0,
        ]);
        return response()->json(['message' => ($request['lang'] === 'an') ? 'Register successful' : 'نجح التسجيل']);
    }
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => ($request['lang'] === 'an') ? 'Logout successful' : 'تم تسجيل الخروج بنجاح']);
    }
}
