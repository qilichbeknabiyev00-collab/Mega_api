<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    public function index()
    {
        return response()->json(Sale::with('product')->orderBy('id', 'desc')->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'nullable|exists:products,id',
            'product_name' => 'required_without:product_id|string',
            'quantity' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
        ]);

        $data['product_name'] = $data['product_name'] ?? optional(Product::find($data['product_id']))->name;
        $data['total'] = $data['price'] * $data['quantity'];

        DB::transaction(function () use ($data) {
            // agar product_id berilgan bo'lsa, mahsulot miqdorini kamaytirish
            if (!empty($data['product_id'])) {
                $product = Product::lockForUpdate()->find($data['product_id']);
                if ($product) {
                    // agar yetarli miqdor bo'lmasa - xato qaytarish
                    if ($product->quantity < $data['quantity']) {
                        abort(422, 'Yetarli miqdor yo‘q');
                    }
                    $product->quantity -= $data['quantity'];
                    $product->save();
                }
            }
            Sale::create($data);
        });

        return response()->json(['message' => 'Sotuv qo‘shildi'], 201);
    }

    public function destroy(Sale $sale)
    {
        // agar kerak bo'lsa, o'chirilganda product miqdorini qaytarish - logikani siz belgilaysiz
        $sale->delete();
        return response()->json(['message' => 'Sotuv o‘chirildi']);
    }
}
