<?php

namespace App\Http\Controllers;

use App\Models\review;
use Exception;
use Illuminate\Http\Request;
use Pest\Concerns\Expectable;
use PhpParser\Node\Stmt\TryCatch;

class ReviewController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $all=review::with(['product','User'])->get();
        return response()->json([
            'data'=>$all,
        ]);
        } catch (Exception $error) {
            return response()->json([
                'data'=>$error->getMessage(),
                ]);
        }
    }

    /**
     * Store a newly created resource in storage.
     */	
    public function store(Request $request)
    {
        try {
            $review=review::create([
            'rating'=>$request->rating,
            'comment'=>$request->comment,
            'pro_id'=>$request->pro_id,
            'user_id'=>$request->user_id,
        ]);
        return response()->json([
            'data'=>$review->load(['products','users']),
        ]);
        } catch (Exception $error) {
            return response()->json([
                'data'=>$error->getMessage(),
            ]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(review $review)
    {
        return response()->json([
            'data'=>$review
        ]);
    }

    
    public function update(Request $request, string $id)
{
    try {
        $review = Review::findOrFail($id);

        $validated = $request->validate([
            'rating' => 'required|numeric|min:1|max:5',
            'comment' => 'required|string|max:1000',
            'pro_id' => 'required|exists:products,id',
        ]);
        $review->update($validated);

        return response()->json([
            'success' => true,
            'data' => $review->load(['products', 'users']),
        ]);

    } catch (Exception $error) {
        return response()->json([
            'success' => false,
            'message' => $error->getMessage(),
        ], 500);
    }
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $reviw=review::findOrFail($id);
           $reviw->delete();
            return response()->json([
            'data'=>$reviw,
            'massege'=>'data is deleted seccessfuly',
            ]);
        } catch (Exception $error) {
            return response()->json([
                'error'=>$error->getMessage(),
            ]);
        }
    }
}
