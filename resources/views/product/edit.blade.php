@extends('admin.app')
@section('content')

<form method="POST" enctype='multipart/form-data'  action="{{ route('product.update') }}">
    @csrf

    <div class="container py-5 h-100">

        <div class="col">
            <div class="card card-registration my-4">
                <div class="row g-0">

                    <div class="col-xl-12">
                        <div class="card-body  text-black">
                            <div class="row" style="margin-left: 230px">
                                <h3 class=" text-uppercase">Update form</h3>
                            </div>
                            <input type="hidden" name="id" value="{{ $product->id }}">

                            <div class="row">
                                <div class="col-md-12 mb-4">
                                    <div data-mdb-input-init class="form-outline">
                                        <input type="text" name="category_id" value="{{ $product->category_id }}"
                                            class="form-control form-control-lg" required>
                                        <label class="form-label">Category_id</label>
                                    </div>
                                </div>
                            </div>

                           

                            <div class="row">
                                <div class="col-md-12 mb-4">
                                    <div data-mdb-input-init class="form-outline">
                                        <input type="text" name="name" value="{{ $product->name }}"
                                            class="form-control form-control-lg" required>
                                        <label class="form-label">Name</label>
                                    </div>
                                </div>
                            </div>
                           

                            <div data-mdb-input-init class="form-outline mb-4">
                                <input type="number" name="price" value="{{ $product->price }}"
                                    class="form-control form-control-lg">
                                <label class="form-label">price</label>
                            </div>

                            <div data-mdb-input-init class="form-outline mb-4">
                                <input type="file" name="image" value="{{ $product->image }}"
                                    class="form-control form-control-lg">
                                <label class="form-label">upload image</label>
                            </div>

                            <div data-mdb-input-init class="form-outline mb-4">
                                <input type="text" name="stock" value="{{ $product->stock }}"
                                    class="form-control form-control-lg">
                                <label class="form-label">stock</label>
                            </div>

                            <div class="d-flex  pt-3">
                                <button type="submit" data-mdb-button-init data-mdb-ripple-init
                                    class="btn btn-warning btn-lg">Submit form</button>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</form>
@endsection