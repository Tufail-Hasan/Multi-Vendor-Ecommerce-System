<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Cart;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    // Show all orders of logged in user
    public function index()
    {
        $orders = Order::with('items.product')->where('user_id',Auth::id())->latest()->get();
        return view('orders.index',compact('orders'));
    }

    // Place order from cart
    public function placeOrder()
    {
        $carts = Cart::with('product')->where('user_id',Auth::id())->get();

        if($carts->isEmpty()){
            return redirect()->back()->with('error','Cart is empty');
        }

        $total = $carts->sum(function($cart){
            return $cart->product->price * $cart->quantity;
        });

        $order = Order::create([
            'user_id'=>Auth::id(),
            'total_amount'=>$total,
            'status'=>'pending'
        ]);

        foreach($carts as $cart){
            OrderItem::create([
                'order_id'=>$order->id,
                'product_id'=>$cart->product_id,
                'quantity'=>$cart->quantity,
                'price'=>$cart->product->price
            ]);
        }

        // Clear cart after order
        Cart::where('user_id',Auth::id())->delete();

        return redirect()->route('orders.index')->with('success','Order placed successfully');
    }
}
