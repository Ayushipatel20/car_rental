<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;

class ReviewController extends Controller
{
    public function saveReview(Request $request)
    {
        DB::table('reviews')->insert([
            'name' => $request->name,
            'rating' => $request->rating,
            'message' => $request->message,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return back()->with('success','Review Added Successfully');
    }
}