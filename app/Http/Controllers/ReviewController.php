<?php

namespace App\Http\Controllers;

use App\Models\Order;

use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function review(Request $request)
    {
        $data = $request->validate([
            'food_id' => 'required',
            'rating' => 'required',
            'comment' => 'nullable',
            'imagephoto' => 'nullable', // Validate image upload
        ]);


        $hasOrdered = Order::where('user_id', auth()->id())
            ->where('food_id', $request->food_id)
            ->where('status', 'Delivered') // or 'Completed'
            ->exists();
        if (!$hasOrdered) {

            // If the user has not ordered the food, redirect back with an error message
            return redirect()->back()->with('error', 'You can only review foods you have purchased.');
        }

        // Handle file upload if an image is provided
        if ($request->hasFile('imagephoto')) {
            $file = $request->file('imagephoto');
            $fileName = auth()->id() . '_review_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/reviews'), $fileName);
            $data['imagephoto'] = $fileName; // Save the file name to the database
        }
        // Set the user ID from the authenticated user
        $data['user_id'] = auth()->id();

        // Create the review
        Review::create($data);
        return redirect()->back()->with('success', 'Review submitted successfully');
    }
    public function index()
    {
        $reviews = Review::with(['user', 'food'])->get();
        return view('reviews.index', compact('reviews'));
    }

    public function destroy($id)
    {
        $review = Review::findOrFail($id);
        // Optional: delete image file from server
        if ($review->imagephoto && file_exists(public_path('images/reviews/' . $review->imagephoto))) {
            unlink(public_path('images/reviews/' . $review->imagephoto));
        }
        $review->delete();
        return redirect()->back()->with('success', 'Review deleted successfully');
    }
}
