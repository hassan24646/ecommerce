@extends('layout.app')

@section('content')
    <div class="container my-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>Our Products</h2>
            <a href="{{ route('cart.index') }}" class="btn btn-primary">
                <i class="fas fa-shopping-cart"></i> View Cart
            </a>
        </div>
    
        <div class="row">
            @foreach ($products as $product)
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <img src="{{ $product->image }}" alt="{{ $product->name }}" class="card-img-top img-fluid"
                            style="height: 250px; object-fit: cover;">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <h5 class="card-title">{{ $product->name }}</h5>
                                <strong class="text-success">{{ $product->price }}$</strong>
                            </div>
                            <a href="{{ route('cart.add', $product->id) }}" class="btn btn-primary">
                                <i class="fas fa-shopping-cart"></i> Add to Cart
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    
    @endsection
