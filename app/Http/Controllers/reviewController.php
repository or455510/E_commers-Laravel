<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Review;

class reviewController extends Controller
{
    // عرض جميع المراجعات
    public function review()
    {
        $reviews = Review::all();
        return view('reviews', compact('reviews'));
    }

    // تخزين مراجعة جديدة
    public function storeReview(Request $request)
    {
        $validatedData = $request->validate([
            'name'    => 'required|string|max:50',
            'email'   => 'required|email|max:100',
            'phone'   => 'required|string|max:20',
            'subject' => 'required|string|max:100',
            'message' => 'required|string|max:500',
        ]);

        Review::create($validatedData);

        return redirect()->route('reviews')->with('success', 'Review submitted successfully!');
    }
}
