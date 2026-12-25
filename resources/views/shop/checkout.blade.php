
@extends('layouts.app')

@section('title', 'Checkout')

@section('content')

<style>
    .checkout-card {
        background: white;
        border: 1px solid #eeeaf5;
        border-radius: 20px;
        padding: 25px;
        box-shadow: 0 5px 25px rgba(70,40,110,.05);
    }

    .checkout-heading {
        color: #5b21b6;
        font-weight: 800;
    }

    .checkout-btn {
        background: #7c3aed;
        color: white;
        border: 0;
        border-radius: 12px;
        padding: 13px 20px;
        font-weight: 700;
    }

    .checkout-btn:hover {
        background: #5b21b6;
        color: white;
    }

    .summary-total {
        color: #7c3aed;
        font-size: 27px;
        font-weight: 800;
    }
</style>

<div class="container py-4">

    <div class="mb-4">
        <a href="{{ route('cart.index') }}"
           class="text-decoration-none"
           style="color:#7c3aed;">
            <i class="bi bi-arrow-left"></i> Back to Cart
        </a>

        <h2 class="fw-bold mt-3">
            <i class="bi bi-credit-card" style="color:#7c3aed;"></i>
            Checkout
        </h2>

        <p class="text-muted">
            Enter your information to complete your order.
        </p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please check your information:</strong>

            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('checkout.store') }}" method="POST">
        @csrf

        <div class="row g-4">

            <!-- CUSTOMER INFORMATION -->
            <div class="col-lg-7">

                <div class="checkout-card">

                    <h5 class="checkout-heading mb-4">
                        <i class="bi bi-person-circle"></i>
                        Customer Information
                    </h5>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Full Name *
                        </label>

                        <input
                            type="text"
                            name="name"
                            class="form-control"
                            value="{{ old('name') }}"
                            placeholder="Enter your full name"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Email Address *
                        </label>

                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            value="{{ old('email') }}"
                            placeholder="example@email.com"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Phone Number *
                        </label>

                        <input
                            type="text"
                            name="phone"
                            class="form-control"
                            value="{{ old('phone') }}"
                            placeholder="Enter your phone number"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Shipping Address *
                        </label>

                        <textarea
                            name="address"
                            class="form-control"
                            rows="4"
                            placeholder="Enter your full delivery address"
                            required>{{ old('address') }}</textarea>
                    </div>

                </div>

            </div>


            <!-- ORDER SUMMARY -->
            <div class="col-lg-5">

                <div class="checkout-card">

                    <h5 class="checkout-heading mb-4">
                        <i class="bi bi-bag-check"></i>
                        Your Order
                    </h5>

                    @foreach($cart as $item)

                        <div class="d-flex justify-content-between gap-3 mb-3">

                            <div>
                                <div class="fw-semibold">
                                    {{ $item['name'] }}
                                </div>

                                <small class="text-muted">
                                    Quantity: {{ $item['quantity'] }}
                                </small>
                            </div>

                            <div class="fw-bold">
                                ${{ number_format(
                                    $item['price'] * $item['quantity'], 2
                                ) }}
                            </div>

                        </div>

                    @endforeach

                    <hr>

                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Shipping</span>
                        <strong>Free</strong>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <span class="fw-bold">Total</span>

                        <span class="summary-total">
                            ${{ number_format($total, 2) }}
                        </span>
                    </div>

                    <button type="submit" class="checkout-btn w-100">
                        <i class="bi bi-check-circle me-2"></i>
                        Place Order
                    </button>

                    <p class="text-muted text-center small mt-3 mb-0">
                        Your order will be saved in our database.
                    </p>

                </div>

            </div>

        </div>
    </form>

</div>

@endsection
