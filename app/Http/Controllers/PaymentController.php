<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;
use App\Models\Order;

class PaymentController extends Controller
{
    // Show all payments
    public function index()
    {
        $payments = Payment::with('order')->latest()->paginate(10);
        return view('payments.index',compact('payments'));
    }

    // Make payment for an order
    public function store(Request $request)
    {
        $request->validate([
            'order_id'=>'required|exists:orders,id',
            'amount'=>'required|numeric',
            'payment_method'=>'required'
        ]);

        Payment::create([
            'order_id'=>$request->order_id,
            'amount'=>$request->amount,
            'payment_method'=>$request->payment_method,
            'status'=>'completed'
        ]);

        // Optionally, update order status
        $order = Order::find($request->order_id);
        $order->update(['status'=>'completed']);

        return redirect()->back()->with('success','Payment successful');
    }
}
