@extends('layouts.app')

@section('content')

<div class="container">

<h3>Edit Product</h3>

<form action="{{ route('products.update',$product->id) }}" method="POST" enctype="multipart/form-data">

@csrf
@method('PUT')

<input type="text" name="name" value="{{ $product->name }}" class="form-control mb-3">

<input type="text" name="price" value="{{ $product->price }}" class="form-control mb-3">

<input type="number" name="stock" value="{{ $product->stock }}" class="form-control mb-3">

<button class="btn btn-primary">Update</button>

</form>

</div>

@endsection
