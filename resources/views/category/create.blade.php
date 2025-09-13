 @extends('admin.app')
@section('content')
<form  method="POST" action="{{route('category.store')}}">
  @csrf

  <div class="container py-5 h-100">

    <div class="col">
      <div class="card card-registration my-4">
        <div class="row g-0">

          <div class="col-xl-12">
            <div class="card-body  text-black">
              <div class="row" style="margin-left: 230px">
                <h3 class=" text-uppercase">Electronic shop</h3>
              </div>
              {{-- <div class="row">
                <div class="col-md-12 mb-4">
                    <div data-mdb-input-init class="form-outline">
                        <label for="exampleInputEmail1" class="form-label">Category Name</label>
                        <select name="product_id" class="form-control">
                            @foreach (App\Models\Product::all() as $product)
                            <option value="{{$product->id}}">{{$product->name}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>   --}}
              <div class="row">
                <div class="col-md-12 mb-4">
                  <div data-mdb-input-init class="form-outline">
                    <input type="text" name="name"  class="form-control form-control-lg" id="exampleInputEmail1" required>
                    <label class="form-label">Name</label>
                  </div>
                </div>
                </div>



                <div class="d-flex  pt-3">
                    <button  type="submit" data-mdb-button-init data-mdb-ripple-init class="btn btn-warning btn-lg">Submit form</button>
                  </div>
                </form>
                @endsection
