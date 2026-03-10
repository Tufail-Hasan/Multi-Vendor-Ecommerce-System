<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $carts = Cart::with('product')->where('user_id',Auth::id())->get();
        $total = $carts->sum(function($cart){
            return $cart->product->price * $cart->quantity;
        });
        return view('cart.index',compact('carts','total'));
    }

    public function add(Request $request, $product_id)
    {
        $cart = Cart::where('user_id',Auth::id())->where('product_id',$product_id)->first();
        if($cart){
            $cart->increment('quantity');
        }else{
            Cart::create([
                'user_id'=>Auth::id(),
                'product_id'=>$product_id,
                'quantity'=>1
            ]);
        }
        return redirect()->back()->with('success','Product added to cart');
    }

    public function update(Request $request, $id)
    {
        $cart = Cart::findOrFail($id);
        $cart->update([
            'quantity'=>$request->quantity
        ]);
        return redirect()->back()->with('success','Cart updated');
    }

    public function remove($id)
    {
        $cart = Cart::findOrFail($id);
        $cart->delete();
        return redirect()->back()->with('success','Product removed from cart');
    }
}
