<?php

namespace App\Http\Controllers;
use App\Enum\OrderStatus;
use App\Helpers\Cart;
use App\Models\Order;
use App\Models\OrderItems;
use Illuminate\Http\Request;

class OrderController extends Controller
{
     public function store(Request $request)
   {
      $order = Order::create([
         'name' => $request->name,
         'email' => $request->email,
         'phone' => $request->phone,
         'address' => $request->address,
         'city' => $request->city,
         'sub_total' => $request->sub_total,
         'grand_total' => $request->grand_total,
         'total_qty' => $request->total_qty,
      ]);

      if ($order) {
         $items = Cart::products();
         foreach ($items as $item) {
            OrderItems::create([
               'order_id' => $order->id,
               'product_id' => $item->id,
               'qty' => $item->qty
            ]);
         }
         $this->clearCart();
      }

      return redirect()->back()->with('success', 'Order placed successfully!');
   }

   

   public function order()
   {
      return redirect()->route('order.store');
   }

   public function billIndex()
   {
      $orders = Order::all();
      return view('billindex', compact('orders'));
   }

   public function clearCart()
   {
      Cart::clear(); 
   }

   public function index()
{
    $orders = Order::latest()->get(); 
    return view('orders.show', compact('orders'));
}
public function show($id)
{
    $order = Order::with('orderItems.product')->findOrFail($id);
    return view('orders.order_details', compact('order'));
}
public function delete($id)
{
    $item = OrderItems::find($id); 
    if (!$item) {
        return redirect()->back()->with('error', 'Item not found.');
    }

    $item->delete();
    return redirect()->back()->with('success', 'Deleted successfully.');
}

public function update(Request $request, Order $order)
{
    $request->validate([
        'status' => ['required'],
    ]);

    $status = OrderStatus::tryFrom($request->status);

    if (!$status) {
        return redirect()->back()->with('error', 'Invalid order status selected.');
    }

    $order->status = $status;
    $order->save();

    return redirect()->back()->with('success', 'Order status updated successfully!');
}



// public function updateStatus(Request $request, $id)
// {
//    $order = Order::findOrFail($id);
//    $order->status = $request->input('status');
//    $order->save();

//     return  redirect()->back()->with('success', 'Order status updated successfully!');
// }


}

