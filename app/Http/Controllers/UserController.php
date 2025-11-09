<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{

    public function registerUser(Request $request){
        $validate_user = $request->validate([
            "username" => "required|string|max:13",
            "password" => "required|string|max:8"
        ]);

        $create_user = User::create([
        "username" => $validate_user['username'],
        "password" => bcrypt($validate_user['password']),
        ]);

        $token = $create_user->createToken('auth_token')->plainTextToken;

        return response()->json([
            "reply" => "User registered successfully",
            "token" => $token
        ], 201);

    }
     public function login(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $user = User::where('username', $validated['username'])->first();

        if (!$user || !Hash::check($validated['password'], $user->password)) {
            return response()->json([
                "reply" => "Invalid Username or Password",
            ]);
        }


        $user->tokens()->delete();

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Login successful',
            'token' => $token,
            'user' => $user,
        ], 200);
    }

}
