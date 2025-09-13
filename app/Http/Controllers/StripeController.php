<?php
namespace App\Http\Controllers;

use App\Helpers\Cart as HelpersCart;
use Stripe\Stripe ;
use App\Models\order;
use App\Models\OrderItems;
use App\Models\Cart;
use Illuminate\Http\Request;
use Stripe\Charge;

use Stripe\Exception\CardException;

class StripeController extends Controller
{
    public function stripe(Request $data)
    {

        $grand_total = $data->input('grand_total');
        $name = $data->input('name');
        $email = $data->input('email');
        $phone = $data->input('phone');
        $address = $data->input('address');
        $city = $data->input('city');

        $zip_code = $data->input('zip_code');


        return view('stripe', compact('grand_total', 'name', 'email', 'phone', 'address', 'city', 'zip_code'));
    }


    public function stripestore(Request $request)
    {
        
       
        if (!$request->has('stripeToken')) {
            return redirect()->back()->with('error', 'Payment failed: Stripe token is missing.');
        }


        Stripe::setApiKey(env('STRIPE_SECRET'));


        try {
            $charge = Charge::create([
                'source' => $request->stripeToken,
                'description' => 'Payment From Customer',
                'amount' => $request->grand_total * 100,
                'currency' => 'usd',
            ]);

           
             $order = Order::create([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'address' => $request->address,
                'city' => $request->city,
                'zip_code' => $request->zip_code,
                'sub_total' => $request->sub_total ?? 0,
                'grand_total' => $request->grand_total,
                'total_qty' => $request->total_qty ?? 1,
            ]);
            

        //     return redirect()->back()->with('success', 'Your payment was successful. Thank you!');
        // } catch (CardException $e) {
        //     return redirect()->back()->with('error', 'Payment failed: ' . $e->getMessage());
        // }
        if (!$order) {
            return redirect()->back()->with('error', 'Order could not be created.');
        }

       
        $items = HelpersCart::products(); 
        foreach ($items as $item) {
            OrderItems::create([
                'order_id' => $order->id,
                'product_id' => $item->id,
                'qty' => $item->qty
            ]);
           
        }

       
        $this->clearCart();

        return redirect('shop')->with('success', 'Order placed successfully!');
    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
    }
}


private function clearCart()
{
    HelpersCart::clear(); 


    }
}

