<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\Voucher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class OrderController extends Controller
{
    public function store($Cartid, $code)
    {
        // Logic to store the order based on the Cart ID
        // This is where you would typically handle the order creation logic
        // For example, you might retrieve the cart, create an order, and save it to the database

        $voucher = Voucher::where('code', $code)->first();

        $cart = Cart::find($Cartid);
        $data = [
            'user_id' => auth()->id(),
            'food_id' => $cart->food_id,
            'voucher_id' => $voucher->id ?? null,
            'price' => $cart->food->discounted_price != '' ?
                $cart->food->discounted_price : $cart->food->price,
            'quantity' => $cart->quantity,
            'name' => $cart->user->name,
            'phone' => '9876543678',
            'address' => 'chitwan',
        ];
        if ($voucher) {
            $data['total_price'] = $data['price'] * $data['quantity'] - $voucher->discount_value;
        } else {
            $data['total_price'] = $data['price'] * $data['quantity'];
        }
        // print_r($data);
        // die;
        $order = Order::create($data);
        $msg = [
            'name' => $order->user->name,
            'food_name' => $order->food->name,
            'price' => $order->price,
            'quantity' => $order->quantity,
            'address' => $order->address,
        ];

        Mail::send('emails.neworder', $msg, function ($message) use ($order) {
            $message->to($order->user->email)
                ->subject('Order Placed ');
        });
        $cart->delete();
        return redirect()->route('mycart')->with('success', 'Order placed successfully');
    }
    public function store_esewa(Request $request, $cartid)
    {
        // dd($request->all());
        $data = $request->data;
        $data = base64_decode($data);
        //convert to arrayAdd commentMore actions
        $data = json_decode($data, true);
        if ($data['status'] == 'COMPLETE') {
            $cart = Cart::find($cartid);
            $orderData = [
                'user_id' => auth()->id(),
                'food_id' => $cart->food_id,
                'price' => $cart->food->discounted_price != '' ?
                    $cart->food->discounted_price : $cart->food->price,
                'quantity' => $cart->quantity,
                'name' => $cart->user->name,
                'phone' => '9876543678',
                'address' => 'chitwan',
                'payment_method' => 'eSewa',
                'payment_status' => 'Paid',
            ];
            Order::create($orderData);
            $cart->delete();
            return redirect()->route('mycart')->with('success', 'Order placed successfully!!');
        }
    }


    public function index()
    {
        $orders = Order::latest()->paginate(8);
        return view('orders.index', compact('orders'));
    }

    public function update_status($orderid, $status)
    {


        $order = Order::find($orderid);
        //update the stock
        if (($order->status == 'Pending' || $order->status == 'pending' ||  $order->status == 'Cancelled') && ($status == 'Processing' || $status == 'Delivered')) {
            $order->food->stock -= $order->quantity;
            $order->food->save();
        }
        if ($order->status == 'Processing' || $order->status == 'Delivered') {
            if ($status == 'Pending' || $status == 'Cancelled') {
                $order->food->stock += $order->quantity;
                $order->food->save();
            }
        }


        $order->status = $status;
        $order->payment_status = $status == 'Delivered' ? 'Paid' : ($order->payment_method == 'eSewa' ? 'Paid' : 'Unpaid');
        $order->save();
        //Send email to user
        $msg = [
            'name' => $order->user->name,
            'status' => $status,
        ];
        Mail::send('emails.orderstatus', $msg, function ($message) use ($order) {
            $message->to($order->user->email)
                ->subject('Order Status Update');
        });
        return back()->with('success', 'Order status updated successfully');
    }
}
