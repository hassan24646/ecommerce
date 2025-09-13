 @extends('admin.app')

@section('content')
   
   
    {{-- <div class="container">
        <h2>Order Details (ID: {{ $order->id }})</h2>

        <table class="table">
            <tr>
                <th>Order ID</th>
                <td>{{ $order->id }}</td>
            </tr>
            <tr>
                <th>Customer Name</th>
                <td>{{ $order->name }}</td>
            </tr>
            <tr>
                <th>Order Status</th>
                <td>
                    <form action="{{ route('orders.update', $order->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <select name="status" class="form-control" onchange="this.form.submit()">
                            @foreach(['pending', 'processing', 'completed', 'canceled'] as $status)
                                <option value="{{ $status }}" {{ $order->status == $status ? 'selected' : '' }}>
                                    {{ ucfirst($status) }}
                                </option>
                            @endforeach
                        </select>
                    </form>
                </td>
            </tr>
        </table>

        <h3>Order Items</h3>
        <table class="table">
            <thead>
                <tr>
                    <th>Product ID</th>
                    <th>Product Name</th>
                    <th>Product Price</th>
                    <th>Quantity</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($order->orderItems as $item)
                    <tr>
                        <td>{{ $item->product_id }}</td>
                        <td>{{ $item->product->name ?? 'Unknown' }}</td>
                        <td>{{ $item->product->price }}</td>
                        <td>{{ $item->qty }}</td>
                        <td> 
                            <a href="{{ route('order.delete', $item->id) }}" 
                               class="btn btn-danger" 
                               onclick="return confirm('Are you sure you want to delete this item?')">
                               Delete
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <a href="{{ route('orders.index') }}" class="btn btn-primary">Back to Orders</a>
    </div> --}}
   
    <div class="container">
        <h2>Order Details (ID: {{ $order->id }})</h2>

        <table class="table">
            <tr>
                <th>Order ID</th>
                <td>{{ $order->id }}</td>
            </tr>
            <tr>
                <th>Customer Name</th>
                <td>{{ $order->name }}</td>
            </tr>
            <tr>
                <th>Order Status</th>
                <td>
                    <form action="{{ route('orders.update', $order->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <select name="status" class="form-control" onchange="this.form.submit()">
                            @foreach(App\Enum\OrderStatus::cases() as $status)
                            <option value="{{ $status->value }}" {{ $order->status->value === $status->value ? 'selected' : '' }}>
                                {{ ucfirst(strtolower($status->value)) }}
                            </option>
                            @endforeach
                        </select>
                    </form>
                </td>
            </tr>
        </table>

        <h3>Order Items</h3>
        <table class="table">
            <thead>
                <tr>
                    <th>Product ID</th>
                    <th>Product Name</th>
                    <th>Product Price</th>
                    <th>Quantity</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($order->orderItems as $item)
                    <tr>
                        <td>{{ $item->product_id }}</td>
                        <td>{{ $item->product->name ?? 'Unknown' }}</td>
                        <td>{{ $item->product->price }}</td>
                        <td>{{ $item->qty }}</td>
                        <td> 
                            <a href="{{ route('order.delete', $item->id) }}" 
                               class="btn btn-danger" 
                               onclick="return confirm('Are you sure you want to delete this item?')">
                               Delete
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <a href="{{ route('orders.index') }}" class="btn btn-primary">Back to Orders</a>
    </div>

@endsection






