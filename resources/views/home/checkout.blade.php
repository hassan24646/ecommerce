@extends('layout.app')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h2 class="text-center mb-4">Checkout</h2>
        </div>
        <div class="d-flex justify-content-end mb-3">
            <a href="{{ route('showproducts') }}" class="btn btn-outline-primary">Continue Shopping</a>
        </div>
    </div>
    <form action="{{ route('stripe') }}" method="" >
        @csrf
        <input type="hidden" name="total_qty" value="{{ App\Helpers\Cart::qty() }}">
        {{-- <input type="hidden" name="sub_total" value="{{ App\Helpers\Cart::grandTotal() }}">  --}}
        <input type="hidden" name="grand_total" value="{{ App\Helpers\Cart::grandTotal() }}">

        <div class="row">
            <!-- Billing Details -->
            <div class="col-md-6">
                <div class="card shadow-sm p-4 mb-4">
                    <h4 class="mb-3">Billing Details</h4>
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" class="form-control" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Phone</label>
                        <input type="text" class="form-control" name="phone" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <input type="text" class="form-control" name="address" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">City</label>
                        <input type="text" class="form-control" name="city" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Zip Code</label>
                        <input type="text" class="form-control" name="zip_code" required>
                    </div>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="col-md-6">
                <div class="card shadow-sm p-4 mb-4">
                    <h4 class="mb-3">Order Summary</h4>
                    <ul class="list-group mb-3">
                        @foreach (App\Helpers\Cart::products() as $product)
                            <li class="list-group-item d-flex justify-content-between">
                                <span>{{ $product->name }}</span>
                                <span>${{ $product->price }}</span>
                            </li>
                        @endforeach
                        <li class="list-group-item d-flex justify-content-between fw-bold">
                            <span>Total</span>
                            <span>${{ App\Helpers\Cart::grandTotal() }}</span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Payment Method -->
            {{-- <div class="col-md-6 offset-md-3">
                <div class="card shadow-sm p-4">
                    <h4 class="mb-3">Payment Method</h4>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="payment_method" value="credit_card" checked>
                        <label class="form-check-label">Credit Card</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="payment_method" value="paypal">
                        <label class="form-check-label">PayPal</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="payment_method" value="cod">
                        <label class="form-check-label">Cash on Delivery</label>
                    </div> --}}
                    
                    <!-- Submit Button -->
                    <button type="submit" class="btn btn-primary w-100 mt-3">Place Order</button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection



    
