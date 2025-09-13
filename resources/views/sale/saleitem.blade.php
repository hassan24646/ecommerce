@extends('admin.app')
@section('content')

<div class="container">
    <h2>Sale Details (ID: {{ $sale->id }})</h2> 

    <table class="table">

       
       
        <tr>
            <th>Sale Date</th>
            <td>{{ $sale->created_at->format('d-m-Y') }}</td>
        </tr>
       
    </table>

    <h3>Purchased Items</h3>
    <table class="table table-bordered">
        <thead>
                <tr>
                  
                    <th>Sale ID</th>
                    <th>Category</th>
                    <th>Product</th>
                    <th>Quantity</th>
                    <th>Price</th>
                    <th>Total</th>
                    
                </tr>
            </thead>
            <tbody>
                 @foreach ($saleItems as $item)
                    <tr>
                        
                        <td>{{ $item->sale_id }}</td>
                        <td>{{ $item->category }}</td>
                        <td>{{ $item->product }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>{{ $item->price }}</td>
                        <td>{{ $item->total }}</td>
                        
                    </tr>
                @endforeach 
            </tbody>
        </table>
        

   

    {{-- <a href="{{ route('sales.show' , $sale->id) }}" class="btn btn-primary">Back to Sales</a> --}}
</div>

@endsection
