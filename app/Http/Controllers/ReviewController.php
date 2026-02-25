<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Review;
use Illuminate\Http\Request;
use App\Http\Requests\StoreReviewRequest;
use App\Http\Resources\ReviewResource;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
public function store(StoreReviewRequest $request, Book $book)
    {
        $review = $book->reviews()->create([
            'user_id' => Auth::id(),
            'review' => $request->review,
        ]);

        return new ReviewResource($review);
    }

    public function update(StoreReviewRequest $request, Review $review){

        if ($review->user_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $review->update($request->validated());

        return new ReviewResource($review);
    }

    public function destroy(Review $review)
    {
        
        if ($review->user_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $review->delete();

        return response()->json(['message' => 'Review deleted successfully']);
    }
}