<?php

namespace App\Http\Controllers\Frontend;

use App\Services\Frontend\ReviewService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\ReviewRequest;
use App\Models\ProductReview;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ReviewController extends Controller
{
  public function __construct(protected ReviewService $reviewService) {}
  public function getReview(Request $request)
  {
    $review = $this->reviewService->getReviewById($request->input('review_id'));

    if ($review) {
      return response()->json([
        'success' => true,
        'data' => [
          'review' => $review->review,
          'rating' => (int) $review->rating,
          'productreview' => (string) ($review->productreview ?? ''),
          'images' => $review->reviewImages->map(function ($img) {
            return url('public/reviews/' . $img->image);
          })->toArray()
        ]
      ]);
    }

    return response()->json(['success' => false, 'message' => 'Review not found.'], 404);
  }

  public function submitReview(ReviewRequest $request): JsonResponse
  {
    $result = $this->reviewService->createOrUpdateReview($request);

    return response()->json($result);
  }
}
