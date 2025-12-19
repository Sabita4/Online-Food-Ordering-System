@extends('welcome')

@section('recommendation')
    <div class="container">
        <h2>Top Selling Foods</h2>
        <ul>
            @foreach ($topFoods as $food)
                <li>{{ \App\Models\Food::find($food->food_id)->name }} (Ordered: {{ $food->total }} times)</li>
            @endforeach
        </ul>

        <h2>Your Past Orders</h2>
        <ul>
            @foreach ($userFoods as $food)
                <li>{{ \App\Models\Food::find($food->food_id)->name }} (Ordered: {{ $food->total }} times)</li>
            @endforeach
        </ul>
    </div>
@endsection
