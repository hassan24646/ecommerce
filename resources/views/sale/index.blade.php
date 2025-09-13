@extends('admin.app')
@section('content')
<div class="container mt-4">
    <div class="row g-3">
        {{-- Category --}}
        <div class="col-md-6">
            <label class="fw-bold form-label" style="color: black;">Category</label><br>
            <select name="category" id="categoryDropdown" class="form-control Upper_Section">
                <option value="">Select Category</option>
                @foreach (App\Models\Category::all() as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        {{-- Product --}}
        <div class="col-md-6">
            <label class="fw-bold form-label" style="color: black;">Product</label>
            <select name="product" id="productDropdown" class="form-control">
                <option value="">Select Product</option>
            </select>
        </div>

        <input type="hidden" name="product_id[]" value="PRODUCT_ID_HERE">

        {{-- Price --}}
        <div class="col-md-6">
            <label for="productPrice" class="form-label fw-bold text-dark">Price</label>
            <input type="text"  class="form-control" id="productPrice" value="">
        </div>

        {{-- Stock --}}
        <div class="col-md-6">
            <label for="productStock" class="form-label fw-bold text-dark">Stock</label>
            <input type="number" readonly class="form-control" id="productStock" value="">
        </div>

        {{-- Quantity --}}
        <div class="col-md-6">
            <label for="productQuantity" class="form-label fw-bold text-dark">Quantity</label>
            <input type="number" class="form-control" id="productQuantity" value="">
        </div>

        {{-- Sub Total --}}
        <div class="col-md-6">
            <label for="productSubTotal" class="form-label fw-bold text-dark">Sub Total</label>
            <input type="text" class="form-control" id="productSubTotal" value="">
        </div>

        {{-- Add to Table Button --}}
        <div class="col-12 text-end mt-3">
            <button class="btn fw-bold text-light" style="background-color: rgba(35, 20, 172, 0.8);" id="addToTable">
                Add
            </button>
        </div>
    </div>
</div>
<div class="row mt-4 " style="background-color: rgb(23, 125, 241);">
    <div class="col-md-12 my-1">
        <h3 class="d-flex justify-content-center text-light">Selected Products</h3>
    </div>
</div>

<div class="row m-3">
    <div class="col-md-12">
        <form method="POST" action="{{ route('sale.store') }}" id="tForm">
            @csrf
            <table class="table">
                <thead>
                    
                    <th>Category</th>
                    <th>Product</th>
                    <th>Quantity</th>
                    <th>Price</th>
                    <th>Total</th>
                    <th>Action</th>
                </thead>
                <tbody id="tdata">

                </tbody>
            </table>
    </div>
</div>
<div class="row m-3">
    <div class="col-md-2">
        <button type="submit" class="btn text-light form-control inter" style="background-color: rgb(52, 96, 179);"
            id="storeTable">Store & Print</button>
    </div>
</div>
 </form> 
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function () {
            $('#categoryDropdown').on('change', function () {
                const categoryId = $(this).val();
                const productDropdown = $('#productDropdown');
    
                productDropdown.html('<option value="">Loading...</option>');
                $('#productStock').val('');
                $('#productPrice').val('');
    
                if (categoryId) {
                    $.ajax({
                        url: `/products/${categoryId}`, // Laravel route
                        type: 'GET',
                        success: function (products) {
                            productDropdown.html('<option value="">Select Product</option>');
                            products.forEach(function (product) {
                                productDropdown.append(
                                    `<option value="${product.id}" data-stock="${product.stock}" data-price="${product.price}">${product.name}</option>`
                                );
                            });
                        },
                        error: function () {
                            alert('Error loading products.');
                        }
                    });
                }
            });
    
            $('#productDropdown').on('change', function () {
                const selected = $(this).find('option:selected');
                const stock = selected.data('stock');
                const price = selected.data('price');
                const originalStock = stock;
    
                $('#productStock').val(stock || '');
                $('#productPrice').val(price || '');
    
                $('#productQuantity').off().on('input', function () {
                    const quantity = parseInt($(this).val());
    
                    if (quantity < 0) {
                        alert('Quantity cannot be negative!');
                        $(this).val(0);
                        $('#productSubTotal').val(0);
                        $('#productStock').val(originalStock);
                    } else if (quantity > stock) {
                        alert('Not enough stock!');
                        $(this).val(0);
                        $('#productSubTotal').val(0);
                        $('#productStock').val(originalStock);
                    } else {
                        const subTotal = quantity * price;
                        $('#productSubTotal').val(subTotal || '');
                        $('#productStock').val(stock - quantity);
                    }
    
                    if (quantity === 0) {
                        $('#productSubTotal').val(0);
                        $('#productStock').val(originalStock);
                    }
                });
            });
        });

        $('#addToTable').on('click', function () {
    const tCategory = $('#categoryDropdown option:selected').text();
    const tProduct = $('#productDropdown option:selected').text();
    // const tProductID = $('#productDropdown option:selected').val();
    const tProductID = $('#productDropdown option:selected').val(); // This is the ID
    const tQuantity = $('#productQuantity').val();
    const tPrice = $('#productPrice').val();
    const tTotal = $('#productSubTotal').val();

    // Basic validation
    if (!tProductID || tQuantity <= 0) {
        alert("Please select valid product and quantity.");
        return;
    }

    // Append row to table
    $('#tdata').append(`
        <tr>
            <td>${tCategory}<input type="hidden" name="category[]" value="${tCategory}"></td>
           <td>${tProduct}<input type="hidden" name="product[]" value="${tProduct}"><input type="hidden" name="product_id[]" value="${tProductID}"></td>
            <td>${tQuantity}<input type="hidden" name="quantity[]" value="${tQuantity}"></td>
            <td>${tPrice}<input type="hidden" name="price[]" value="${tPrice}"></td>
            <td>${tTotal}<input type="hidden" name="total[]" value="${tTotal}"></td> 
            <td><button type="button" class="btn text-light bg-danger deleteBtn">Delete</button></td>
        </tr>
    `);

    // Reset form fields
    $('.Upper_Section').val('');
    $('#productDropdown').html('<option value="">Select Product</option>');
    $('#productStock, #productPrice, #productQuantity, #productSubTotal').val('');

    // Delete row
    $('.deleteBtn').off().on('click', function () {
        $(this).closest('tr').remove();
    });
});

    </script>
    


@endsection