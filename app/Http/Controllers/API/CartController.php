<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    
    public function addToCart(Request $request)
    {
       
       $request->validate([
        'product_id' => 'required|integer',
        'quantity' => 'required|integer|min:1',
    ]);
       
        $user = auth()->user();

         if (!$user) {
        return response()->json(['message' => 'Unauthenticated'], 401);
    }

     $product = Product::find($request->product_id);
    if (!$product) {
        return response()->json(['message' => 'Product not found'], 404);
    }

       
        $cart = Cart::firstOrCreate(
            ['user_id' => $user->id, 'status' => 'open'],
            ['total_amount' => 0]
        );

       
        $item = CartItem::where('cart_id', $cart->id)
                        ->where('product_id', $request->product_id)
                        ->first();

        if ($item) {
          
            $item->quantity += $request->quantity;
            $item->line_total = $item->quantity * $item->unit_price;
            $item->save();
        } else {
            
           

            CartItem::create([
                'cart_id' => $cart->id,
                'product_id' => $product->id,
                'user_id' => $user->id,
                'quantity' => $request->quantity,
                'unit_price' => $product->price,
                'line_total' => $request->quantity * $product->price,
            ]);
        }

       
        $cart->total_amount = CartItem::where('cart_id', $cart->id)->sum('line_total');
        $cart->save();

        return response()->json([
            'message' => 'Product added to cart successfully',
            'cart' => $cart->load('items.product')
        ]);
    }

   
    public function viewCart()
    {
        $user = auth()->user();

        $cart = Cart::where('user_id', $user->id)
                    ->where('status', 'open')
                    ->with('items.product')
                    ->first();

        if (!$cart) {
            return response()->json(['message' => 'Cart is empty'], 200);
        }

        return response()->json([
            'cart' => $cart
        ]);
    }
}
