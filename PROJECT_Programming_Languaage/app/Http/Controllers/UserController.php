<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public static $lang = null;
    public function language(Request $request)
    {
        $lang = $request['lang'];
    }
    public function login(Request $request)
    {
        // $lang = 'an';
        if (Auth::attempt($request->only('number', 'password'))) {
            $user = User::where('number', $request['number'])->first();
            $token = $user->createToken('auth_token')->plainTextToken;
            return response()->json(['message' => 'Login successful', 'token' => $token]);
        } else {
            return response()->json(['message' => (UserController::$lang === 'an') ? 'Login Failed: number or password incorrect' : 'فشل تسجيل الدخول اسم المستخدم او كلمة السر خطا'], 401);
        }
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'number' => 'required|unique:users,number',
            'password' => 'required|min:8',
            'address' => 'required|string',
        ]);
        // $lang = $request['lang'];

        $user = User::create([
            'name' => $request['name'],
            'number' => $request['number'],
            'password' => bcrypt($request['password']),
            'address' => $request['address'] ?? null,
        ]);

        $order = Order::create([
            'user_id' => $request->user()->id,
            'status' => 'not pinned',
            'payment_status' => 'unpaid',
            'delivery_address' => $request['address'] ?? null,
            'payment_info' => null,
            'total_price' => 0,
        ]);
        return response()->json(['message' => (UserController::$lang === 'an') ? 'Register successful' : 'نجح تسجيل الدخول']);
    }
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => (UserController::$lang === 'an') ? 'Logout successful' : 'تم تسجيل الخروج بنجاح']);
    }
}
