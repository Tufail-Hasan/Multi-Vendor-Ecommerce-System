@extends('layouts.app')

@section('content')
<div class="container">

<h3>My Orders</h3>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

@if($orders->count() > 0)
@foreach($orders as $order)

<div class="card mb-3">

<div class="card-header">
Order #{{ $order->id }} - Status: {{ ucfirst($order->status) }} - Total: ${{ $order->total_amount }}
</div>

<div class="card-body">

<table class="table table-bordered">

<thead>
<tr>
<th>Product</th>
<th>Price</th>
<th>Quantity</th>
<th>Subtotal</th>
</tr>
</thead>

<tbody>
@foreach($order->items as $item)
<tr>
<td>{{ $item->product->name }}</td>
<td>${{ $item->price }}</td>
<td>{{ $item->quantity }}</td>
<td>${{ $item->price * $item->quantity }}</td>
</tr>
@endforeach
</tbody>

</table>

@if($order->status != 'completed')
<form action="{{ route('payments.store') }}" method="POST">
@csrf

<input type="hidden" name="order_id" value="{{ $order->id }}">
<input type="hidden" name="amount" value="{{ $order->total_amount }}">

<select name="payment_method" class="form-control mb-2" style="width:150px;">
<option value="cod">COD</option>
<option value="card">Card</option>
<option value="paypal">Paypal</option>
</select>

<button class="btn btn-success btn-sm">Pay Now</button>

</form>
@endif

</div>
</div>

@endforeach

@else
<p>No orders found</p>
@endif

</div>
@endsection
