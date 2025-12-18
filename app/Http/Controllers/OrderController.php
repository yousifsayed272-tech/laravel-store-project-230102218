<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        
        if ($user->role === 'admin' || $user->role === 'employee') {
            // Admin and employee can see all orders
            $orders = Order::with('user', 'product')->latest()->get();
        } elseif ($user->role === 'customer') {
            // Customer can only see their own orders
            $orders = Order::with('product')->where('user_id', $user->id)->latest()->get();
        } else {
            abort(403, 'Unauthorized');
        }
        
        return view('orders.index', compact('orders'));
    }
}