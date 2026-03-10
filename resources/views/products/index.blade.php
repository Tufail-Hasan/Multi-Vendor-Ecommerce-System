@extends('layouts.app')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between mb-4">
        <h3>Products</h3>
        <a href="{{ route('products.create') }}" class="btn btn-primary">Add Product</a>
    </div>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Name</th>
                <th>Vendor</th>
                <th>Category</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Status</th>
                <th>Action</th>
                <th>Cart</th>
                <th>Review</th>
            </tr>
        </thead>

        <tbody>

        @foreach($products as $product)

        <tr>

            <td>{{ $product->id }}</td>

            <td>
                @if($product->image)
                    <img src="{{ asset('storage/'.$product->image) }}" width="50">
                @endif
            </td>

            <td>{{ $product->name }}</td>

            <td>{{ $product->vendor->name }}</td>

            <td>{{ $product->category->name }}</td>

            <td>${{ $product->price }}</td>

            <td>{{ $product->stock }}</td>

            <td>
                @if($product->status)
                    <span class="badge bg-success">Active</span>
                @else
                    <span class="badge bg-danger">Inactive</span>
                @endif
            </td>

            <td>
                <a href="{{ route('products.edit',$product->id) }}" class="btn btn-warning btn-sm">
                    Edit
                </a>

                <form action="{{ route('products.destroy',$product->id) }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')

                    <button class="btn btn-danger btn-sm">
                        Delete
                    </button>
                </form>
            </td>

            <td>
                <form action="{{ route('cart.add', $product->id) }}" method="POST">
                    @csrf
                    <button class="btn btn-success btn-sm">
                        Add to Cart
                    </button>
                </form>
            </td>

            <td>

                <form action="{{ route('reviews.store') }}" method="POST">

                    @csrf

                    <input type="hidden" name="product_id" value="{{ $product->id }}">

                    <select name="rating" class="form-control mb-1">
                        <option value="5">5 ⭐</option>
                        <option value="4">4 ⭐</option>
                        <option value="3">3 ⭐</option>
                        <option value="2">2 ⭐</option>
                        <option value="1">1 ⭐</option>
                    </select>

                    <textarea name="review" class="form-control mb-1" placeholder="Write review"></textarea>

                    <button class="btn btn-primary btn-sm">
                        Submit
                    </button>

                </form>

            </td>

        </tr>

        @endforeach

        </tbody>

    </table>

    {{ $products->links() }}

</div>

@endsection
