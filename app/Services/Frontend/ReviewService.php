<?php

namespace App\Services\Frontend;

use App\Models\ProductReview;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;
use Vinkla\Hashids\Facades\Hashids;

class ReviewService
{
  public function getReviewById($reviewId)
  {
    $id = (int) $reviewId;
    if ($id <= 0 || !Auth::check()) {
      return null;
    }

    return ProductReview::with('reviewImages:id,review_id,image')
      ->where('id', $id)
      ->where('user_id', Auth::id())
      ->first();
  }

  public function createOrUpdateReview($request): array
  {
    $user = Auth::user();
    if (!$user) {
      return ['success' => false, 'message' => 'Please sign in to submit a review.'];
    }

    $variantId = (int) $request->input('product_variant_id');
    if (!$user->hasCompletedOrderForVariant($variantId)) {
      return ['success' => false, 'message' => 'You can only review products from your completed orders.'];
    }

    $isEdit = $request->filled('review_id');
    $review = $isEdit
      ? ProductReview::where('id', (int) $request->input('review_id'))
          ->where('user_id', $user->id)
          ->first()
      : ProductReview::where('user_id', $user->id)
          ->where('variant_id', $variantId)
          ->first();

    if ($isEdit && !$review) {
      return ['success' => false, 'message' => 'Review not found or access denied.'];
    }

    if (!$review) {
      $review = new ProductReview(['user_id' => $user->id]);
    }

    $storedFilenames = [];

    try {
      DB::transaction(function () use ($request, $review, $variantId, &$storedFilenames) {
        $review->fill([
          'variant_id'    => $variantId,
          'productreview' => trim(strip_tags((string) $request->input('productreview', ''))),
          'rating'        => max(1, min(5, (int) $request->input('rating'))),
          'status'        => 1,
        ]);
        $review->save();

        if ($request->hasFile('images')) {
          foreach ($review->reviewImages as $img) {
            Storage::disk('public')->delete('reviews/' . $img->image);
            $img->delete();
          }

          $uploadedImages = is_array($request->file('images'))
            ? $request->file('images')
            : [$request->file('images')];

          foreach ($uploadedImages as $image) {
            if ($image && $image->isValid()) {
              $ext = strtolower($image->extension() ?: 'jpg');
              $filename = time() . '_' . Str::random(12) . '.' . $ext;
              $image->storeAs('reviews', $filename, 'public');
              $storedFilenames[] = $filename;
              $review->reviewImages()->create(['image' => $filename]);
            }
          }
        }
      });

      return [
        'success' => true,
        'message' => $review->wasRecentlyCreated
          ? 'Thank you for your review!'
          : 'Review updated successfully!',
      ];
    } catch (Throwable $e) {
      foreach ($storedFilenames as $filename) {
        Storage::disk('public')->delete('reviews/' . $filename);
      }
      report($e);

      return [
        'success' => false,
        'message' => 'Unable to save your review right now. Please try again.',
      ];
    }
  }

  public function createOrUpdateProductReview($request)
  {

    $review = $request->filled('review_id')
      ? ProductReview::where('id', $request->review_id)
      ->where('user_id', Auth::id())
      ->first()
      : new ProductReview(['user_id' => Auth::id()]);

    if (!$review) {
      return ['success' => false, 'message' => 'Review not found or access denied.'];
    }

    $review->fill([
      'variant_id' => $request->product_variant_id,
      'productreview' => $request->productreview,
      'rating' => $request->rating,
      'status' => 1,
      'created_by' => Auth::id(),
      'created_at' => now(),
      'updated_at' => now(),
      'updated_by' => Auth::id()
    ])->save();

    // If updating and new images are uploaded, delete old images
    if ($request->filled('review_id') && $request->hasFile('images')) {
      foreach ($review->reviewImages as $img) {
        Storage::disk('public')->delete('reviews/' . $img->image);
        $img->delete();
      }
    }

    // Upload new images
    if ($request->hasFile('images')) {
      $uploadedImages = is_array($request->file('images'))
        ? $request->file('images')
        : [$request->file('images')]; // Support single or multiple files

      foreach ($uploadedImages as $image) {
        if ($image && $image->isValid()) {
          $filename = time() . '_' . uniqid() . '_' . $image->getClientOriginalName();
          $image->storeAs('reviews', $filename, 'public');
          $review->reviewImages()->create(['image' => $filename]);
        }
      }
    }

    return [
      'success' => true,
      'data' => [
        'id' => $review->id,
        'productreview' => $review->productreview ?? '',
        'rating' => $review->rating,
        'variant_id' => Hashids::encode($review->variant_id), // Encode the variant_id
      ],
      'message' => $request->filled('review_id')
        ? 'Review updated successfully!'
        : 'Thank you for your review!',
    ];
  }
}
