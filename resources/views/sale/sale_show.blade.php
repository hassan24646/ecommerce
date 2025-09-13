@extends('admin.app')

@section('content')

@php
    $sales = App\Models\Sale::with('saleItems')->get();
    $grandTotal = 0; // Initialize grand total
@endphp

<table class="table">
    <thead>
        <th>Sale ID</th>
        <th>Total Sale</th>
        <th>Date</th>
        <th>Action</th>
    </thead>
    <tbody>
        @foreach ($sales as $sale)
            @php
                $totalAmount = $sale->saleItems->sum('total'); // Sale ka total
                $grandTotal += $totalAmount; // Add to grand total
            @endphp
            <tr>
                <td>{{ $sale->id }}</td>
                <td>{{ number_format($totalAmount, 2) }}</td>
                <td>{{ $sale->created_at->format('d-m-Y') }}</td>
                <td>
                    <a href="{{ route('sales.show', $sale->id) }}" class="btn btn-info btn-sm">View Items</a>
                    <a href="{{ route('sale.delete', $sale->id) }}" class="btn btn-danger btn-sm"
                       onclick="return confirm('Are you sure you want to delete this item?')">Delete</a>  
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

{{-- Grand Total Row --}}
<div class="mt-4">
    <h4><strong>Grand Total = Rs. {{ number_format($grandTotal, 2) }}</strong></h4>
</div>

@endsection
