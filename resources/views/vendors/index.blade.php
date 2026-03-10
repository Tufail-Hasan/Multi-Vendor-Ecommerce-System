@extends('layouts.app')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between mb-3">

        <h3>Vendors List</h3>

        <a href="{{ route('vendors.create') }}" class="btn btn-primary">
            Add Vendor
        </a>

    </div>

    <table class="table table-bordered">

        <thead class="table-dark">

            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Shop Name</th>
                <th>Address</th>
                <th>Action</th>
            </tr>

        </thead>

        <tbody>

        @foreach($vendors as $vendor)

        <tr>

            <td>{{ $vendor->id }}</td>
            <td>{{ $vendor->name }}</td>
            <td>{{ $vendor->email }}</td>
            <td>{{ $vendor->phone }}</td>
            <td>{{ $vendor->shop_name }}</td>
            <td>{{ $vendor->address }}</td>

            <td>

                <a href="{{ route('vendors.edit',$vendor->id) }}"
                   class="btn btn-warning btn-sm">

                   Edit

                </a>

                <form action="{{ route('vendors.destroy',$vendor->id) }}"
                      method="POST"
                      style="display:inline">

                    @csrf
                    @method('DELETE')

                    <button class="btn btn-danger btn-sm">

                        Delete

                    </button>

                </form>

            </td>

        </tr>

        @endforeach

        </tbody>

    </table>

</div>

@endsection
