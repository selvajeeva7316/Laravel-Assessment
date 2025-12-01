<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use JWTAuth;

use App\Models\User;
use Tymon\JWTAuth\Exceptions\JWTException;

    class AuthController extends Controller
    {
        
        public function register(Request $request)
        {

            $request->validate([
                "name" => "required|string|max:255",
                "email" => "required|email|unique:users,email",
                "password" => "required|min:8|confirmed"
            ]);

            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ]);

            return response()->json([
                'message' => 'User registered successfully'
            ], 201);
        }

    public function login(Request $request){

        $credentials = $request->only('email','password');

        if(!$token = JWTAuth::attempt($credentials)){

            return response()->json([
                'message' => 'Invalid login credentials'
            ], 401);
        }

         return response()->json([
            'token' => $token,
            'user' => auth()->user()
        ]);
    }
}
