@extends('layout.app')
@section('content')
    <h2>Search Results</h2>
    <div class="row">
        @foreach ($products as $product)
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <img src="{{ $product->image }}" alt="{{ $product->name }}" class="card-img-top img-fluid"
                        style="height: 200px; object-fit: cover;">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="card-title">{{ $product->name }}</h5>
                            <strong class="text-success">{{ $product->price }}$</strong>
                        </div>
                        <a href="{{ route('cart.add', $product->id) }}" class="btn btn-primary w-100">
                            <i class="fas fa-shopping-cart"></i> Add to Cart
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
