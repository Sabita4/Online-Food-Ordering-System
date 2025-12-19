<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Food;

class RecommendationController extends Controller
{
    public function index()
    {
        // Top-selling foods
        $topFoods = DB::table('orders')
            ->select('food_id', DB::raw('count(*) as total'))
            ->groupBy('food_id')
            ->orderByDesc('total')
            ->take(3)
            ->get();

        // User past orders
        $userFoods = DB::table('orders')
            ->select('food_id', DB::raw('count(*) as total'))
            ->where('user_id', auth()->id())
            ->groupBy('food_id')
            ->orderByDesc('total')
            ->take(5)
            ->get();

        // Send data to Blade
        return view('recommendation.index', compact('topFoods', 'userFoods'));
    }
}
