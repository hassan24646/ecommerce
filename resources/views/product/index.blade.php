@extends('admin.app')
@section('content')
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-2 text-gray-800">Tables</h1>
    <p class="mb-4">DataTables is a third party plugin that is used to generate the demo table below.
        For more information about DataTables, please visit the <a target="_blank" href="https://datatables.net">official
            DataTables documentation</a>.</p>

    <!-- DataTales Example -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">DataTables Example</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>ID</th>
                           <th>Category</th> 
                            <th>Name</th>
                            <th>price</th>
                            <th>image</th>
                            <th>stock</th>
                            <th>Action</th>
                            <th>Action</th>

                        </tr>
                    </thead>
                    <tbody>
                        {{-- @foreach ($products as $key => $product ) --}}
                        @foreach (App\Models\Product::all() as $key => $product)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                               <td>{{ $product->category->name }}</td>
                                <td>{{ $product->name }}</td>
                               <td>{{ $product->price }}</td>
                               <td>
                                <img src="{{ asset($product->image) }}" height="30" width="30">
                            </td>
                            <td>{{ $product->stock }}</td>
                                <td>
                                    <a href="{{ route('product.delete', $product->id) }}" class="btn btn-danger"
                                        onclick="return confirm('Are you sure you want to delete this item?')">Delete</a> 

                                </td>
                                <td>
                                    <a href="{{ route('product.edit', $product->id) }}" class="btn btn-secondary">Edit</a> 
                                </td>

                            </tr>
                        @endforeach 
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

    
@endsection