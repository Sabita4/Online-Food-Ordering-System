<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'quantity' => 'required',
            'food_id' => 'required'
        ]);
        $data['user_id'] = auth()->id();
        // Check if the product already exists in the cart for the userAdd commentMore actions
        $existingCart = Cart::where('user_id', $data['user_id'])
            ->where('food_id', $data['food_id'])
            ->first();

        if ($existingCart) {
            // If it exists, update the quantity
            $existingCart->quantity = $data['quantity'];
            $existingCart->save();
            return back()->with('success', 'Food quantity updated in cart.');
        }

        Cart::create($data);
        return back()->with('success', 'Food added to cart successfully.');
    }
    public function destroy(Request $request)
    {
        $cartid = $request->input('id');
        $cart = Cart::findOrFail($cartid);
        $cart->delete();

        return back()->with('success', 'Food removed from cart successfully.');
    }
}
