<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{
    public function register(Request $request){
        $input = $request->validate([
            'name'=>'required|string',
            'email'=>'required|email',
            'password'=>'required|min:6'
        ]);

        $input['password'] = Hash::make($request->password);

        $register = User::create($input);

        $token = JWTAuth::fromUser($register);

        return response(
            [
            'status'=>201,
            'message'=>"Register Successfully.",
            'user'=>$register,
            'token'=>$token
            ]
            );

    }   

    
    public function login(Request $request){
        $input = $request->only('email','password');

        if (!$token = JWTAuth::attempt($input)) {
            return response()->json([
                'status' => 402,
                'message' => "Login Failed.",
            ]);
        }   
        $user = JWTAuth::user();

        return response()->json([
            'status' => 200,
            'message' => "Login Success.",
            'token' => $token,
            'role' => $user->role,
            'userName' => $user->name
        ]);
    }
}
