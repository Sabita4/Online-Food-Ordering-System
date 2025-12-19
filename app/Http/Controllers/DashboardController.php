<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Food;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function dashboard()
    {
        $totalusers = User::where('role', 'user')->count();
        $totalorders = Order::where('status', '!=', 'Cancelled')->count();
        //total revenue from delivered orders
        $allorders = Order::where('status', 'Delivered')->get();
        $totalrevenue = 0;
        foreach ($allorders as $order) {
            $totalrevenue += $order->price * $order->quantity;
        }
        $totalcategories = Category::count();
        $totalfoods = Food::count();
        $totalpendingorders = Order::where('status', 'Pending')->count();
        //categories and their food counts for pie chart
        $allcat = Category::orderBy('priority', 'asc')->get();
        foreach ($allcat as $cat) {
            $cat->totalfoods = Food::where('category_id', $cat->id)->count();
        }
        // for the chart,
        $allcategories = $allcat->pluck('name')->toArray();
        $allfoods = $allcat->pluck('totalfoods')->toArray();
        $allcategories = json_encode($allcategories);
        $allfoods = json_encode($allfoods);

        //Top selling foods for bar-chart
        $topFoods = DB::table('orders')
            ->leftjoin('food', 'orders.food_id', '=', 'food.id')
            ->select('food.name', DB::raw('SUM(orders.quantity) as total_sold'))
            ->where('orders.status', 'Delivered')
            ->groupBy('food.name')
            ->orderByDesc('total_sold')
            ->limit(7)
            ->get();


        $topFoodNames = json_encode($topFoods->pluck('name'));
        $topFoodSales = json_encode($topFoods->pluck('total_sold'));
        // dd(DB::table('orders')->where('status', 'Delivered')->count());
        // dd($topFoods);
        // Monthly revenue by category for stacked bar chart
        $months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        $currentYear = date('Y');

        // Get all categories' names
        $categories = Category::pluck('name')->toArray();

        // Prepare empty data matrix: [ 'Category1' => [0,0,...], 'Category2' => [...], ... ]
        $dataMatrix = [];
        foreach ($categories as $category) {
            $dataMatrix[$category] = array_fill(0, 12, 0);
        }

        // For each category and month, calculate monthly sales
        foreach ($categories as $category) {
            foreach ($months as $index => $month) {
                $monthNum = date('m', strtotime($month));
                $monthlySum = Order::join('food', 'orders.food_id', '=', 'food.id')
                    ->join('categories', 'food.category_id', '=', 'categories.id')
                    ->where('categories.name', $category)
                    ->where('orders.status', 'Delivered')
                    ->whereYear('orders.created_at', $currentYear)
                    ->whereMonth('orders.created_at', $monthNum)
                    ->sum(DB::raw('orders.price * orders.quantity'));

                $dataMatrix[$category][$index] = (float) $monthlySum;
            }
        }

        // Encode for JavaScript
        $monthsJson = json_encode($months);
        $categoriesJson = json_encode($categories);
        $dataMatrixJson = json_encode($dataMatrix);


        return view('dashboard', compact(
            'totalcategories',
            'totalfoods',
            'totalusers',
            'totalorders',
            'totalrevenue',
            'totalpendingorders',
            'allcategories',
            'allfoods',
            'topFoodNames',
            'topFoodSales',
            'categoriesJson',
            'monthsJson',
            'dataMatrixJson',
            'monthsJson'
        ));
    }
}
