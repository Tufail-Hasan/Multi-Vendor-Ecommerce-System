@extends('layouts.app')

@section('content')

<div class="container">
<h3>Your Cart</h3>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

@if($carts->count() > 0)
<table class="table table-bordered">
<thead>
<tr>
<th>Product</th>
<th>Price</th>
<th>Quantity</th>
<th>Total</th>
<th>Action</th>
</tr>
</thead>
<tbody>

@foreach($carts as $cart)
<tr>
<td>{{ $cart->product->name }}</td>
<td>${{ $cart->product->price }}</td>
<td>
<form action="{{ route('cart.update',$cart->id) }}" method="POST" style="display:flex;">
@csrf
<input type="number" name="quantity" value="{{ $cart->quantity }}" class="form-control me-2" style="width:70px;">
<button class="btn btn-primary btn-sm">Update</button>
</form>
</td>
<td>${{ $cart->product->price * $cart->quantity }}</td>
<td>
<form action="{{ route('cart.remove',$cart->id) }}" method="POST">
@csrf
@method('DELETE')
<button class="btn btn-danger btn-sm">Remove</button>
</form>
</td>
</tr>
@endforeach

<tr>
<td colspan="3" class="text-end"><strong>Total:</strong></td>
<td colspan="2"><strong>${{ $total }}</strong></td>
</tr>

</tbody>
</table>

<a href="#" class="btn btn-success">Proceed to Checkout</a>

@else
<p>Your cart is empty</p>
@endif

</div>

<form action="{{ route('orders.place') }}" method="POST">
@csrf
<button class="btn btn-success">Place Order</button>
</form>

@endsection
