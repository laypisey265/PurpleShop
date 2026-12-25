
@extends('layouts.app')

@section('content')
<div class="container">

    <div class="d-flex justify-content-between mb-4">
        <h2>Customer Details</h2>

        <a href="{{ route('customers.index') }}"
           class="btn btn-secondary">
            Back
        </a>
    </div>

    <div class="card">
        <div class="card-header">
            Customer Information
        </div>

        <div class="card-body">

            <table class="table table-bordered">
                <tr>
                    <th width="200">Customer ID</th>
                    <td>{{ $customer->id }}</td>
                </tr>

                <tr>
                    <th>Name</th>
                    <td>{{ $customer->name }}</td>
                </tr>

                <tr>
                    <th>Email</th>
                    <td>{{ $customer->email }}</td>
                </tr>

                <tr>
                    <th>Phone</th>
                    <td>{{ $customer->phone }}</td>
                </tr>

                <tr>
                    <th>Address</th>
                    <td>{{ $customer->address ?? 'N/A' }}</td>
                </tr>

                <tr>
                    <th>Created At</th>
                    <td>{{ $customer->created_at }}</td>
                </tr>
            </table>

            <a href="{{ route('customers.edit', $customer->id) }}"
               class="btn btn-warning">
                Edit Customer
            </a>

            <a href="{{ route('customers.index') }}"
               class="btn btn-secondary">
                Back to List
            </a>

        </div>
    </div>
</div>
@endsection
