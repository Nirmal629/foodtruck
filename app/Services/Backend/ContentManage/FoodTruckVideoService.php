<?php

namespace App\Services\Backend\ContentManage;

use App\Models\FoodTruckVideo;
use App\Services\Backend\BaseFormService;
use App\Services\ImageUploadService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class FoodTruckVideoService extends BaseFormService
{
  public function __construct(protected ImageUploadService $imageUploadService)
  {
    parent::__construct(FoodTruckVideo::class, 'Food Truck Video', 'foodTruckVideo');
  }

  public function getCreateData(): array
  {
    $nextOrder = (int) FoodTruckVideo::max('sort_order') + 1;
    $base = $this->getBaseCreateData();
    $base['foodTruckVideo']->sort_order = $nextOrder;
    $base['foodTruckVideo']->status = 1;

    return $base;
  }

  public function getEditData(int $id): array
  {
    return $this->getBaseEditData($id);
  }

  public function storeData(Request $request): JsonResponse
  {
    return $this->saveRecord($request);
  }

  public function updateData(Request $request, int $id): JsonResponse
  {
    return $this->saveRecord($request, $id);
  }

  protected function saveRecord(Request $request, ?int $id = null): JsonResponse
  {
    $existing = $id ? FoodTruckVideo::findOrFail($id) : null;
    $oldVideo = $existing?->video;
    $oldPoster = $existing?->poster;
    $uploadedVideoName = null;
    $uploadedPosterName = null;

    try {
      if ($request->hasFile('video')) {
        $videoFile = $request->file('video');
        $extension = strtolower($videoFile->getClientOriginalExtension() ?: $videoFile->guessExtension() ?: 'mp4');
        $videoFileName = uniqid('reel_', true) . '_' . Str::random(6) . '.' . $extension;

        if (!Storage::disk('public')->exists(FoodTruckVideo::UPLOAD_DIR)) {
          Storage::disk('public')->makeDirectory(FoodTruckVideo::UPLOAD_DIR);
        }

        $storedPath = Storage::disk('public')->putFileAs(
          FoodTruckVideo::UPLOAD_DIR,
          $videoFile,
          $videoFileName
        );

        if (!$storedPath) {
          return response()->json([
            'success' => false,
            'message' => 'Failed to save uploaded video file.',
          ], 500);
        }

        $uploadedVideoName = $videoFileName;
      }

      if ($request->hasFile('poster')) {
        $upload = $this->imageUploadService->uploadImage(
          $request->file('poster'),
          'food-truck-videos',
          '',
          true
        );

        if (empty($upload['filename'])) {
          if ($uploadedVideoName) {
            $this->deleteStoredFile($uploadedVideoName);
          }

          return response()->json([
            'success' => false,
            'message' => 'Failed to process uploaded poster image.',
          ], 500);
        }

        $uploadedPosterName = $upload['filename'];
      }

      $item = DB::transaction(function () use ($request, $id, $existing, $uploadedVideoName, $uploadedPosterName) {
        return FoodTruckVideo::persist([
          'title'       => trim((string) $request->input('title')),
          'badge'       => trim((string) $request->input('badge')),
          'tag'         => trim((string) $request->input('tag')),
          'description' => trim((string) $request->input('description')),
          'sort_order'  => (int) ($request->input('sort_order', 0) ?? 0),
          'status'      => (int) $request->input('status', 1),
          'video'       => $uploadedVideoName ?? $existing?->video,
          'poster'      => $uploadedPosterName ?? $existing?->poster,
        ], $id);
      });

      if ($uploadedVideoName && $oldVideo && $oldVideo !== $uploadedVideoName) {
        $this->deleteStoredFile($oldVideo);
      }

      if ($uploadedPosterName && $oldPoster && $oldPoster !== $uploadedPosterName) {
        $this->deleteStoredImage($oldPoster);
      }

      return response()->json([
        'success' => true,
        'message' => __('response.success.' . ($id ? 'update' : 'create'), ['item' => 'Food Truck Video']),
        'value'   => $item->encodedId(),
      ]);
    } catch (Throwable $e) {
      if ($uploadedVideoName) {
        $this->deleteStoredFile($uploadedVideoName);
      }
      if ($uploadedPosterName) {
        $this->deleteStoredImage($uploadedPosterName);
      }

      report($e);

      return response()->json([
        'success' => false,
        'message' => __('response.error.' . ($id ? 'update' : 'create'), ['item' => 'Food Truck Video']),
      ], 500);
    }
  }

  protected function deleteStoredFile(string $filename): void
  {
    if (!str_contains($filename, '/')) {
      Storage::disk('public')->delete(FoodTruckVideo::UPLOAD_DIR . '/' . $filename);
    }
  }

  protected function deleteStoredImage(string $filename): void
  {
    if (!str_contains($filename, '/')) {
      Storage::disk('public')->delete([
        FoodTruckVideo::UPLOAD_DIR . '/' . $filename,
        FoodTruckVideo::UPLOAD_DIR . '/thumbnail/' . $filename,
      ]);
    }
  }
}
