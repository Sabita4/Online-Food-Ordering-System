<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Category;
use App\Models\Food;
use App\Models\Order;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PagesController extends Controller
{
    public function home()
    {
        // $latestfoods = Food::with('category', 'reviews')->latest()->take(10)->get();
        // $categories = Category::withCount('foods')->orderBy('order', 'asc')->get();
        // return view('welcome', compact('latestfoods', 'categories'));
        $latestfoods = Food::latest()->take(10)->get();
        $topFoods = DB::table('orders')
            ->select('food_id', DB::raw('count(*) as total'))
            ->groupBy('food_id')
            ->orderByDesc('total')
            ->take(5)
            ->get();

        // User past orders
        $userFoods = DB::table('orders')
            ->select('food_id', DB::raw('count(*) as total'))
            ->where('user_id', auth()->id())
            ->groupBy('food_id')
            ->orderByDesc('total')
            ->take(5)
            ->get();
        return view('welcome', compact('latestfoods', 'topFoods', 'userFoods'));
    }
    public function viewfood($id)
    {
        $food = Food::findorFail($id);
        $relatedfoods = Food::where('category_id', $food->category_id)
            ->where('id', '!=', $id)
            ->take(10)
            ->get();
        //Add this line to load reviews from Reviews model:
        $reviews = Review::where('food_id', $id)->with('user')->get();
        return view('viewfood', compact('food', 'relatedfoods', 'reviews'));
    }
    public function categoryfood($catid)
    {
        $category = Category::findOrFail($catid);
        $foods = Food::where('category_id', $catid)->latest()->paginate(8);
        return view('categoryfood', compact('foods', 'category'));
    }
    public function mycart()
    {
        $userid = auth()->id();
        $carts = Cart::where('user_id', $userid)->get();
        foreach ($carts as $cart) {
            if ($cart->food->stock < $cart->quantity) {
                $cart->quantity = $cart->food->stock;
                $cart->save();
            }
        }
        return view('cart', compact('carts'));
    }
    public function myorders()
    {
        $userid = auth()->id();
        $orders = Order::where('user_id', $userid)->latest()->get();
        return view('myorders', compact('orders'));
    }
    public function checkout($cartid)
    {
        $cart = Cart::findOrFail($cartid);
        return view('checkout', compact('cart'));
    }

    public function cancelorder(Request $request)
    {
        $orderid = $request->input('orderid');
        $order = Order::where('id', $orderid)->where('user_id', auth()->id())->first();
        if ($order) {
            $order->status = 'Cancelled';
            $order->save();
            return redirect()->back()->with('success', 'Order cancelled successfully.');
        }
    }
    public function search(Request $request)
    {
        $qry = $request->input('query');
        $foods = Food::where('name', 'like', '%' . $qry . '%')->get();
        return view('search', compact('foods'));
    }
}
