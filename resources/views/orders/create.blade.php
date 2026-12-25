
@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Create New Order</h2>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <div class="card-body">

            <form action="{{ route('orders.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Customer</label>
                    <select name="customer_id" class="form-select" required>
                        <option value="">-- Select Customer --</option>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}"
                                {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                {{ $customer->name }} ({{ $customer->phone }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Shipping Address</label>
                    <textarea name="shipping_address"
                              class="form-control"
                              rows="2">{{ old('shipping_address') }}</textarea>
                </div>

                <hr>
                <h5>Order Products</h5>

                <div id="product-list">
                    <div class="row mb-3 product-row">
                        <div class="col-md-6">
                            <label class="form-label">Product</label>
                            <select name="items[0][product_id]"
                                    class="form-select product-select"
                                    required>
                                <option value="">-- Select Product --</option>
                                @foreach($products as $product)
                                    <option value="{{ $product->id }}"
                                            data-price="{{ $product->price }}"
                                            data-stock="{{ $product->stock }}">
                                        {{ $product->name }}
                                        - ${{ number_format($product->price, 2) }}
                                        (Stock: {{ $product->stock }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Quantity</label>
                            <input type="number"
                                   name="items[0][quantity]"
                                   class="form-control quantity-input"
                                   min="1"
                                   value="1"
                                   required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Subtotal</label>
                            <input type="text"
                                   class="form-control subtotal"
                                   value="$0.00"
                                   readonly>
                            <button type="button"
                                    class="btn btn-danger btn-sm mt-2 remove-row">
                                Remove
                            </button>
                        </div>
                    </div>
                </div>

                <button type="button" id="add-product"
                        class="btn btn-success mb-3">
                    + Add Another Product
                </button>

                <div class="text-end mb-3">
                    <h4>Total: $<span id="total">0.00</span></h4>
                </div>

                <button type="submit" class="btn btn-primary">
                    Save Order
                </button>

                <a href="{{ route('orders.index') }}"
                   class="btn btn-secondary">
                    Cancel
                </a>

            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const list = document.getElementById('product-list');
    const addButton = document.getElementById('add-product');
    let rowIndex = 1;

    function calculateTotal() {
        let total = 0;

        list.querySelectorAll('.product-row').forEach(row => {
            const select = row.querySelector('.product-select');
            const quantity = row.querySelector('.quantity-input');
            const option = select.options[select.selectedIndex];

            const price = Number(option?.dataset.price || 0);
            const stock = Number(option?.dataset.stock || 0);
            const qty = Number(quantity.value || 0);

            if (select.value && qty > 0) {
                row.querySelector('.subtotal').value =
                    '$' + (price * qty).toFixed(2);

                quantity.max = stock;
                total += price * qty;
            } else {
                row.querySelector('.subtotal').value = '$0.00';
                quantity.removeAttribute('max');
            }
        });

        document.getElementById('total').textContent =
            total.toFixed(2);
    }

    addButton.addEventListener('click', function () {
        const firstRow = list.querySelector('.product-row');
        const newRow = firstRow.cloneNode(true);

        newRow.querySelectorAll('select, input').forEach(input => {
            input.value = input.classList.contains('quantity-input')
                ? 1 : '';
        });

        newRow.querySelector('.product-select').name =
            `items[${rowIndex}][product_id]`;

        newRow.querySelector('.quantity-input').name =
            `items[${rowIndex}][quantity]`;

        rowIndex++;
        list.appendChild(newRow);
        calculateTotal();
    });

    list.addEventListener('change', calculateTotal);
    list.addEventListener('input', calculateTotal);

    list.addEventListener('click', function (event) {
        if (event.target.classList.contains('remove-row')) {
            const rows = list.querySelectorAll('.product-row');

            if (rows.length > 1) {
                event.target.closest('.product-row').remove();
                calculateTotal();
            }
        }
    });

    calculateTotal();
});
</script>
@endsection
