
@extends('layouts.app')

@section('content')
<div class="container">

    <div class="d-flex justify-content-between mb-4">
        <h2>Order Management</h2>

        <a href="{{ route('orders.create') }}" class="btn btn-primary">
            + Create Order
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card">
        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Order Number</th>
                        <th>Customer</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($orders as $order)
                    <tr>
                        <td>{{ $order->id }}</td>
                        <td>{{ $order->order_number }}</td>
                        <td>{{ $order->customer->name ?? 'N/A' }}</td>
                        <td>${{ number_format($order->total_amount, 2) }}</td>
                        <td>
                            <span class="badge
                                @if($order->status == 'completed') bg-success
                                @elseif($order->status == 'cancelled') bg-danger
                                @elseif($order->status == 'processing') bg-info
                                @else bg-warning text-dark
                                @endif">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('orders.show', $order->id) }}"
                               class="btn btn-info btn-sm">View</a>

                            <a href="{{ route('orders.edit', $order->id) }}"
                               class="btn btn-warning btn-sm">Edit</a>

                            <form action="{{ route('orders.destroy', $order->id) }}"
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('Delete this order?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">
                            No orders found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            {{ $orders->links() }}
        </div>
    </div>
</div>
@endsection
