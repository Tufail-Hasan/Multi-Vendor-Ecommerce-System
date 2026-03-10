<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Review;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{

    public function index()
    {
        $reviews = Review::with('product','user')->latest()->paginate(10);

        return view('reviews.index',compact('reviews'));
    }

    public function store(Request $request)
    {

        $request->validate([
            'product_id'=>'required',
            'rating'=>'required',
            'review'=>'required'
        ]);

        Review::create([
            'user_id'=>Auth::id(),
            'product_id'=>$request->product_id,
            'rating'=>$request->rating,
            'review'=>$request->review
        ]);

        return redirect()->back()->with('success','Review submitted successfully');

    }

}
