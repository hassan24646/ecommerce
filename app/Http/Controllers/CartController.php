<?php
namespace App\Http\Controllers;
use App\Helpers\Cart;
use App\Models\Cart as ModelsCart;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = ModelsCart::all();
        return view('cart.index', compact('cartItems'));
    }
    public function add($id)
    {
        Cart::add($id, 1);
        return redirect()->back();
    }

    public function remove($productId)
    {
        Cart::remove($productId);
        return redirect()->back()->with('success', 'Item removed from cart.');
    }

    public function update(Request $request)
    {

        Cart::clear();

        foreach ($request->products as $key => $product) {
            Cart::add($key, $product['qty']);
        }
        return redirect()->back();
    }
}
