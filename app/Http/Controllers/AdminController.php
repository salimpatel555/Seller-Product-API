<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function createSeller(Request $request){

        try{
            $request->validate([
                'name' => 'required|string',
                'email' => 'required|email|unique:users',
                'mobile' => 'required',
                'country' => 'required',
                'state' => 'required',
                'skills' => 'required|array',
                'skills.*' => 'exists:skills,id',
                'password' => 'required'
            ]);

            DB::beginTransaction();
            $seller = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'mobile' => $request->mobile,
                'country' => $request->country,
                'state' => $request->state,
                'role' => 'seller',
                'password' => bcrypt($request->password)
            ]);
            $seller->skills()->sync($request->skills);
            DB::commit();

            return response()->json([
                'message'=>'Seller Created Successfully',
                'data' => $seller
            ],201);

        }catch(\Exception $e){
            DB::rollBack();

            return response()->json([
                'message' => 'Error Creating Seller',
                'error' => $e->getMessage()
            ],500);
        }
    }


    public function sellerList(){
        try{
            $seller = User::where('role','seller')->with('skills')->paginate(10);
            return response()->json($seller,200);
        }catch(\Exception $e){
            return response()->json(['message'=>'error'],$e->getMessage());
        }
    }
}
