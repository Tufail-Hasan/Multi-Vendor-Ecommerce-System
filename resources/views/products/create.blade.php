@extends('layouts.app')

@section('content')

<div class="container">

<h3>Add Product</h3>

<form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">

@csrf

<div class="mb-3">

<label>Vendor</label>

<select name="vendor_id" class="form-control">

@foreach($vendors as $vendor)

<option value="{{ $vendor->id }}">
{{ $vendor->name }}
</option>

@endforeach

</select>

</div>

<div class="mb-3">

<label>Category</label>

<select name="category_id" class="form-control">

@foreach($categories as $category)

<option value="{{ $category->id }}">
{{ $category->name }}
</option>

@endforeach

</select>

</div>

<div class="mb-3">

<label>Product Name</label>

<input type="text" name="name" class="form-control">

</div>

<div class="mb-3">

<label>Price</label>

<input type="text" name="price" class="form-control">

</div>

<div class="mb-3">

<label>Stock</label>

<input type="number" name="stock" class="form-control">

</div>

<div class="mb-3">

<label>Image</label>

<input type="file" name="image" class="form-control">

</div>

<div class="mb-3">

<label>Description</label>

<textarea name="description" class="form-control"></textarea>

</div>

<div class="mb-3">

<label>Status</label>

<select name="status" class="form-control">

<option value="1">Active</option>
<option value="0">Inactive</option>

</select>

</div>

<button class="btn btn-success">
Save Product
</button>

</form>

</div>

@endsection
