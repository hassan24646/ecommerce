@extends('layout.app')
@section('content')
    {{-- <div class="container">
        <form action="{{ route('cart.update') }}" method="POST">
            @csrf
            <h1 class="text-center">Cart Page</h1>
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th class="product-image">Product Image</th>
                        <th class="product-name">Product</th>
                        <th class="product-price">Price</th>
                        <th class="product-quantity">Quantity</th>
                        <th class="product-total">Subtotal</th>
                        <th class="product-remove">Action</th>
                    </tr>
                </thead>
                <tbody>
                   
                    @foreach (App\Helpers\Cart::products() as $product)
                    <tr>
                        <td class="product-image">
                            <a href="#"><img src="{{ $product->image }}" alt="{{ $product->name }}" style="width: 50px; height: 50px;"></a>
                        </td>
                        <td class="product-name">
                            <a href="#">{{ $product->name }}</a>
                        </td>
                        <td class="product-price">${{ $product->price }}</td>
                        <td class="product-quantity">
                            <label>Quantity</label>
                            <input min="1" name="products[{{ $product->id }}][qty]" max="100" value="{{ $product['qty'] }}" type="number">
                        </td>
                        <td class="product-total">${{ $product->price * $product['qty'] }}</td>
                        <td class="product-remove">
                            <a href="{{ route('cart.remove', $product->id) }}">
                                <i class="fa fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="cart-submit">
                <button class="btn btn-secondary" type="submit">Update</button>
            </div>
        </form>
        </div>  
        <div class="d-flex justify-content-between mt-4">
            <a href="{{ route('showproducts') }}" class="btn btn-outline-primary">
                <i class="fas fa-arrow-left"></i> Continue Shopping
            </a>
            <a href="{{ route('checkout') }}" class="btn btn-primary">
                Checkout <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </form>
</div>   --}}
{{-- <div class="container">
    <form action="{{ route('cart.update') }}" method="POST">
        @csrf

        <!-- Update Button Positioned at Top Right -->
        <div class="d-flex justify-content-end mb-3">
            <button class="btn btn-secondary" type="submit">Update</button>
        </div>

        <h1 class="text-center">Cart Page</h1>
        <table class="table table-hover">
            <thead>
                <tr>
                    <th class="product-image">Product Image</th>
                    <th class="product-name">Product</th>
                    <th class="product-price">Price</th>
                    <th class="product-quantity">Quantity</th>
                    <th class="product-total">Subtotal</th>
                    <th class="product-remove">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach (App\Helpers\Cart::products() as $product)
                <tr>
                    <td class="product-image">
                        <a href="#"><img src="{{ $product->image }}" alt="{{ $product->name }}" style="width: 50px; height: 50px;"></a>
                    </td>
                    <td class="product-name">
                        <a href="#">{{ $product->name }}</a>
                    </td>
                    <td class="product-price">${{ $product->price }}</td>
                    <td class="product-quantity">
                        <label>Quantity</label>
                        <input min="1" name="products[{{ $product->id }}][qty]" max="100" value="{{ $product['qty'] }}" type="number">
                    </td>
                    <td class="product-total">${{ $product->price * $product['qty'] }}</td>
                    <td class="product-remove">
                        <a href="{{ route('cart.remove', $product->id) }}">
                            <i class="fa fa-trash"></i>
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </form>

    <!-- Continue Shopping and Checkout Buttons Properly Aligned -->
    <div class="d-flex justify-content-between mt-4">
        <a href="{{ route('showproducts') }}" class="btn btn-outline-primary">
            <i class="fas fa-arrow-left"></i> Continue Shopping
        </a>
        <a href="{{ route('checkout') }}" class="btn btn-primary">
            Checkout <i class="fas fa-arrow-right"></i>
        </a>
    </div>
</div> --}}
<div class="container">
    <form action="{{ route('cart.update') }}" method="POST">
        @csrf
        <h1 class="text-center">Cart Page</h1>
        <table class="table table-hover">
            <thead>
                <tr>
                    <th class="product-image">Product Image</th>
                    <th class="product-name">Product</th>
                    <th class="product-price">Price</th>
                    <th class="product-quantity">Quantity</th>
                    <th class="product-total">Subtotal</th>
                    <th class="product-remove">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach (App\Helpers\Cart::products() as $product)
                <tr>
                    <td class="product-image">
                        <a href="#"><img src="{{ $product->image }}" alt="{{ $product->name }}" style="width: 50px; height: 50px;"></a>
                    </td>
                    <td class="product-name">
                        <a href="#">{{ $product->name }}</a>
                    </td>
                    <td class="product-price">${{ $product->price }}</td>
                    <td class="product-quantity">
                        <label>Quantity</label>
                        <input min="1" name="products[{{ $product->id }}][qty]" max="100" value="{{ $product['qty'] }}" type="number">
                    </td>
                    <td class="product-total">${{ $product->price * $product['qty'] }}</td>
                    <td class="product-remove">
                        <a href="{{ route('cart.remove', $product->id) }}">
                            <i class="fa fa-trash"></i>
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Buttons Layout -->
        <div class="d-flex justify-content-between mt-4">
            <!-- Left-aligned Buttons -->
            <div class="text-start">
                <a href="{{ route('showproducts') }}" class="btn btn-outline-primary">
                    <i class="fas fa-arrow-left"></i> Continue Shopping
                </a>
                <a href="{{ route('checkout') }}" class="btn btn-primary">
                    Checkout <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            <!-- Right-aligned Update Button -->
            <div class="text-end">
                <button class="btn btn-primary" type="submit">Update</button>
            </div>
        </div>

    </form>
</div>



@endsection

        
        
        

            
       
        
