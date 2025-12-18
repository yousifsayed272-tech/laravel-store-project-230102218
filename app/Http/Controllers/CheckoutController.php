<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use Illuminate\Support\Facades\Log;
use App\Models\User;


class CheckoutController extends Controller
{
    public function store(Product $product)
    {
        $user = auth()->user();
        
        // Debug information
        Log::info('Checkout attempt', [
            'user_id' => $user->id,
            'user_role' => $user->role,
            'product_id' => $product->id,
            'product_name' => $product->name,
            'product_price' => $product->price,
            'user_credit' => $user->credit
        ]);

        if($user->role !== 'customer') {
            abort(403, 'Unauthorized');
        }

        // Check if user has enough credit
        if ($user->credit < $product->price) {
            return redirect()->back()->with('error', 'You do not have enough credit to purchase this product!');
        }

        // Check if product has enough quantity
        if (!isset($product->quantity) || $product->quantity <= 0) {
            return redirect()->back()->with('error', 'This product is out of stock!');
        }

        // Deduct credit from user
        $userModel = User::find($user->id);
        $userModel->credit -= $product->price;
        $userModel->save();

        // Reduce product quantity
        $product->quantity -= 1;
        $product->save();

        // Create order with confirmed status
        Order::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'status' => 'Confirmed',
        ]);

        return redirect()->back()->with('success', 'You bought ' . $product->name . ' successfully! Your credit has been deducted.');
    }
}