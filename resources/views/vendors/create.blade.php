@extends('layouts.app')

@section('content')

<div class="container">

<h3>Add Vendor</h3>

<form action="{{ route('vendors.store') }}" method="POST">

@csrf

<input type="text" name="name" class="form-control mb-2" placeholder="Vendor Name">

<input type="email" name="email" class="form-control mb-2" placeholder="Email">

<input type="text" name="phone" class="form-control mb-2" placeholder="Phone">

<input type="text" name="shop_name" class="form-control mb-2" placeholder="Shop Name">

<input type="text" name="address" class="form-control mb-2" placeholder="Address">

<button class="btn btn-success">Save Vendor</button>

</form>

</div>

@endsection
