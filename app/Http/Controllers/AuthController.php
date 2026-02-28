<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function adminLogin(Request $request){
        try{
            $validated = $request->validate([
                'email' => 'required|email',
                'password' => 'required'
            ]);
            $user = User::where('email',$validated['email'])->where('role','admin')->first();
            if(!$user || !Hash::check($validated['password'],$user->password)){
                return response()->json([
                    'message'=>'Invalid Credentials',
                ],401);
            }
            $token = $user->createToken('admin-token')->plainTextToken;
            return response()->json([
                'token' => $token,
                'role' => $user->role
            ],200);
        }catch(\Exception $e){
            return response()->json([
                'message'=>'Server Error',
                'error'=>$e->getMessage()
            ],500);
        }
    }

    // seller login
    public function sellerLogin(Request $request){
        try{
            $validated = $request->validate([
                'email' => 'required|email',
                'password' => 'required'
            ]);
            $user = User::where('email',$validated['email'])->where('role','seller')->first();
            if (!$user || !Hash::check($validated['password'], $user->password)) {
                return response()->json([
                    'message' => 'Invalid Credentials'
                ], 401);
            }
            $token = $user->createToken('seller-token')->plainTextToken;
            return response()->json([
                'token' => $token,
                'role' => $user->role
            ],200);
        }catch(\Exception $e){
            return response()->json([
                'message'=>'Server Error',
                'error'=>$e->getMessage()
            ],500);
        }
    }
}
