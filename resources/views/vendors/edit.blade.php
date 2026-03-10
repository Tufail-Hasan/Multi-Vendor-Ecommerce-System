@extends('layouts.app')

@section('content')
<div class="container">

    <h3>Edit Vendor</h3>

    <form action="{{ route('vendors.update', $vendor->id) }}" method="POST">
        @csrf
        @method('PUT')

        <input type="text" name="name" class="form-control mb-2" value="{{ $vendor->name }}" required>
        <input type="email" name="email" class="form-control mb-2" value="{{ $vendor->email }}" required>
        <input type="text" name="phone" class="form-control mb-2" value="{{ $vendor->phone }}" required>
        <input type="text" name="shop_name" class="form-control mb-2" value="{{ $vendor->shop_name }}" required>
        <input type="text" name="address" class="form-control mb-2" value="{{ $vendor->address }}" required>

        <button class="btn btn-success mt-2">Update Vendor</button>
        <a href="{{ route('vendors.index') }}" class="btn btn-secondary mt-2">Cancel</a>
    </form>

</div>
@endsection
