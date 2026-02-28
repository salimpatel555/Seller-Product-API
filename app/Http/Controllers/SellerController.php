<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Product;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SellerController extends Controller
{
    public function addProduct(Request $request)
    {
        try {

            $user = Auth::user();
            if (!$user) {
                return response()->json(['message' => 'Unauthenticated'], 401);
            }

            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'required|string',
                'brands' => 'required|array|min:1',
                'brands.*.brand_name' => 'required|string|max:255',
                'brands.*.detail' => 'required|string',
                'brands.*.price' => 'required|numeric|min:1',
                'brands.*.image' => 'required|image|mimes:jpg,jpeg,png|max:2048'
            ]);
            DB::beginTransaction();

            $product = Product::create([
                'user_id' => $user->id,
                'name' => $validated['name'],
                'description' => $validated['description']
            ]);

            foreach ($validated['brands'] as $brand) {

                $imagePath = $brand['image']->store('brands', 'public');

                Brand::create([
                    'product_id' => $product->id,
                    'brand_name' => $brand['brand_name'],
                    'detail' => $brand['detail'],
                    'image' => $imagePath,
                    'price' => $brand['price']
                ]);
            }
            DB::commit();

            return response()->json([
                'message' => 'Product Added Successfully'
            ], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {

            return response()->json([
                'message' => 'Validation Error',
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {

            DB::rollBack();
            return response()->json([
                'message' => 'Error Adding Product',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function productList(){
        $products = Product::where('user_id',Auth::user()->id)->with('brands')->paginate(10);
        return response()->json($products,200);
    }

    public function deleteProduct($id){
        $product = Product::where('user_id',Auth::user()->id)->findOrFail($id);
        $product->delete();
        return response()->json(['message' => 'Product Deleted'],200);
    }

    public function viewPdf($id){
        $product = Product::with('brands')->where('user_id',Auth::user()->id)->findOrFail($id);
        $total = $product->brands->sum('price');
        $pdf = PDF::loadView('pdf.product',compact('product','total'));
        return $pdf->download('product.pdf');
    }

}
