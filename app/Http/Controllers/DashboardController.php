<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth'); // لازم المستخدم يكون مسجل دخول
    }

    public function index()
    {
        $products = Product::all(); // جلب كل المنتجات من قاعدة البيانات
        
        // Debug information
        if (auth()->check()) {
            Log::info('Dashboard access', [
                'user_id' => auth()->id(),
                'user_role' => auth()->user()->role,
                'products_count' => $products->count()
            ]);
        }
        
        return view('dashboard.index', compact('products'));
    }
}
