
@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Edit Order</h2>

    <div class="card">
        <div class="card-body">

            <p><strong>Order Number:</strong> {{ $order->order_number }}</p>
            <p><strong>Customer:</strong> {{ $order->customer->name }}</p>
            <p><strong>Total:</strong> ${{ number_format($order->total_amount, 2) }}</p>

            <form action="{{ route('orders.update', $order->id) }}"
                  method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Order Status</label>
                    <select name="status" class="form-select" required>
                        <option value="pending"
                            {{ $order->status == 'pending' ? 'selected' : '' }}>
                            Pending
                        </option>
                        <option value="processing"
                            {{ $order->status == 'processing' ? 'selected' : '' }}>
                            Processing
                        </option>
                        <option value="completed"
                            {{ $order->status == 'completed' ? 'selected' : '' }}>
                            Completed
                        </option>
                        <option value="cancelled"
                            {{ $order->status == 'cancelled' ? 'selected' : '' }}>
                            Cancelled
                        </option>
                    </select>
                    @error('status')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Shipping Address</label>
                    <textarea name="shipping_address"
                              class="form-control">{{ old('shipping_address', $order->shipping_address) }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary">
                    Update Order
                </button>

                <a href="{{ route('orders.index') }}"
                   class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>
@endsection
