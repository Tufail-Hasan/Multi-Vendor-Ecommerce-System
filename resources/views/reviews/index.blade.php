@extends('layouts.app')

@section('content')

<div class="container">

<h3>Product Reviews</h3>

@if(session('success'))
<div class="alert alert-success">
{{ session('success') }}
</div>
@endif

<table class="table table-bordered">

<thead>

<tr>

<th>ID</th>
<th>User</th>
<th>Product</th>
<th>Rating</th>
<th>Review</th>
<th>Date</th>

</tr>

</thead>

<tbody>

@foreach($reviews as $review)

<tr>

<td>{{ $review->id }}</td>

<td>{{ $review->user->name }}</td>

<td>{{ $review->product->name }}</td>

<td>
⭐ {{ $review->rating }}/5
</td>

<td>{{ $review->review }}</td>

<td>{{ $review->created_at->format('d M Y') }}</td>

</tr>

@endforeach

</tbody>

</table>

{{ $reviews->links() }}

</div>

@endsection
