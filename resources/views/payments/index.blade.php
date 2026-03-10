@extends('layouts.app')

@section('content')

<div class="container">

<h3>Payments</h3>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">

<thead>
<tr>
<th>ID</th>
<th>Order ID</th>
<th>Amount</th>
<th>Payment Method</th>
<th>Status</th>
<th>Date</th>
</tr>
</thead>

<tbody>
@foreach($payments as $payment)
<tr>
<td>{{ $payment->id }}</td>
<td>{{ $payment->order->id }}</td>
<td>${{ $payment->amount }}</td>
<td>{{ strtoupper($payment->payment_method) }}</td>
<td>
@if($payment->status == 'completed')
<span class="badge bg-success">Completed</span>
@elseif($payment->status == 'pending')
<span class="badge bg-warning">Pending</span>
@else
<span class="badge bg-danger">Failed</span>
@endif
</td>
<td>{{ $payment->created_at->format('d M Y') }}</td>
</tr>
@endforeach
</tbody>

</table>

{{ $payments->links() }}

</div>

@endsection
