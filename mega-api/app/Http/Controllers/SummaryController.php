<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\Debt;
use Illuminate\Http\Request;

class SummaryController extends Controller
{
    public function index()
    {
        $totalInventoryValue = Product::sum('total'); // barcha products total summasi
        $totalProductsCount = Product::sum('quantity'); // umumiy miqdor
        $totalDebt = Debt::where('is_paid', false)->sum('amount');

        // oxirgi sotuvlar (misol uchun 10 ta)
        $recentSales = Sale::with('product')->orderBy('created_at', 'desc')->take(10)->get();

        return response()->json([
            'total_inventory_value' => (float)$totalInventoryValue,
            'total_products_count' => (int)$totalProductsCount,
            'total_debt' => (float)$totalDebt,
            'recent_sales' => $recentSales,
        ]);
    }
}
