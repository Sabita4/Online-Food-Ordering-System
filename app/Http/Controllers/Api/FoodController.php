<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Food;
use Illuminate\Http\Request;

class FoodController extends Controller
{
    public function index()
    {
        $foods = Food::all();
        return response()->json([
            'data' => $foods,
            'message' => 'Foods retrived successfully',
            'success' => true,
        ]);
    }
}
