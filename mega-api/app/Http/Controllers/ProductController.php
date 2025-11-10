<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::orderBy('id')->get();
        return response()->json($products);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
        ]);

        $product = Product::create($data);
        return response()->json($product, 201);
    }

    public function show(Product $product)
    {
        return response()->json($product);
    }

    public function update(Request $request,$id)
    
    {
        $product = Product::find($id);
        // dd($product);

            if (!$product) {
            return response()->json([
                'message' => 'Mahsulot topilmadi!'
            ], 400);
        }
        
           $product->update([
          'name' => $request->name,
          'price' => $request->price,
          'quantity' => $request->quantity,
        ]);

    return response()->json([
        'message' => 'Mahsulot muvaffaqiyatli yangilandi!',
        'product' => $product
    ]);
        
    }

       public function destroy($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json([
                'message' => 'Mahsulot topilmadi!'
            ], 404);
        }

        $product->delete();

        return response()->json([
            'message' => 'Mahsulot muvaffaqiyatli o‘chirildi!'
        ], 200);
    }

}
