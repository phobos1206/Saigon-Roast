
@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h2 class="mb-4">Your Shopping Cart</h2>

    <div id="cart-message"></div>

    @php
        $total = 0;
    @endphp

    @if(count($cart) > 0)
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($products as $product)
                        @php
                            $quantity = $cart[$product->id];
                            $subtotal = $product->price * $quantity;
                            $total += $subtotal;
                        @endphp

                        <tr id="cart-row-{{ $product->id }}">
                            <td>{{ $product->name }}</td>
                            <td>{{ number_format($product->price) }} VND</td>
                            <td>
                                <input
                                    type="number"
                                    class="form-control cart-quantity"
                                    style="width: 90px"
                                    min="1"
                                    max="{{ $product->stock }}"
                                    value="{{ $quantity }}"
                                    data-id="{{ $product->id }}"
                                >
                            </td>
                            <td id="subtotal-{{ $product->id }}">
                                {{ number_format($subtotal) }} VND
                            </td>
                            <td>
                                <button
                                    class="btn btn-danger btn-sm remove-item"
                                    data-id="{{ $product->id }}"
                                >
                                    Remove
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="text-end">
            <h4 id="cart-total">
                Total: {{ number_format($total) }} VND
            </h4>

            <a href="{{ route('products.index') }}"
               class="btn btn-outline-dark">
                Continue Shopping
            </a>
        </div>
    @else
        <p>Your shopping cart is empty.</p>
        <a href="{{ route('products.index') }}" class="btn btn-dark">
            Browse Products
        </a>
    @endif
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const csrfToken = @json(csrf_token());

    function showMessage(message, isError = false) {
        document.getElementById('cart-message').innerHTML =
            `<div class="alert ${isError ? 'alert-danger' : 'alert-success'}">${message}</div>`;
    }

    document.querySelectorAll('.cart-quantity').forEach(input => {
        input.addEventListener('change', async function () {
            const id = this.dataset.id;
            const quantity = this.value;

            try {
                const response = await fetch(`/cart/update/${id}`, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ quantity })
                });

                const data = await response.json();

                if (!response.ok) {
                    throw new Error(data.message || 'Unable to update cart.');
                }

                showMessage(data.message);
                location.reload();
            } catch (error) {
                showMessage(error.message, true);
            }
        });
    });

    document.querySelectorAll('.remove-item').forEach(button => {
        button.addEventListener('click', async function () {
            const id = this.dataset.id;

            if (!confirm('Remove this product from your cart?')) return;

            try {
                const response = await fetch(`/cart/remove/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    }
                });

                const data = await response.json();

                if (!response.ok) {
                    throw new Error(data.message || 'Unable to remove product.');
                }

                showMessage(data.message);
                location.reload();
            } catch (error) {
                showMessage(error.message, true);
            }
        });
    });
});
</script>
@endsection
