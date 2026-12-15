<?php

namespace App\Services\Backend\ContentManage;

use App\Models\HomeMenu;
use App\Services\Backend\BaseFormService;
use App\Services\ImageUploadService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

class HomeMenuService extends BaseFormService
{
  public function __construct(protected ImageUploadService $imageUploadService)
  {
    parent::__construct(HomeMenu::class, 'Home Menu', 'homeMenu');
  }

  public function getCreateData(): array
  {
    $nextOrder = (int) HomeMenu::max('sort_order') + 1;
    $base = $this->getBaseCreateData();
    $base['homeMenu']->sort_order = $nextOrder;
    $base['homeMenu']->status = 1;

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
    $existing = $id ? HomeMenu::findOrFail($id) : null;
    $oldImage = $existing?->image;
    $uploadedFilename = null;

    try {
      if ($request->hasFile('image')) {
        $upload = $this->imageUploadService->uploadImage(
          $request->file('image'),
          'home-menus',
          '',
          true
        );

        if (empty($upload['filename'])) {
          return response()->json([
            'success' => false,
            'message' => 'Failed to process uploaded dish image.',
          ], 500);
        }

        $uploadedFilename = $upload['filename'];
      }

      $hasPlateOptions = $request->boolean('has_plate_options') ? 1 : 0;
      $halfPlatePrice = $hasPlateOptions === 1 ? round((float) $request->input('half_plate_price'), 2) : null;
      $fullPlatePrice = $hasPlateOptions === 1 ? round((float) $request->input('full_plate_price'), 2) : null;
      $singlePrice = $hasPlateOptions === 1
        ? ($halfPlatePrice ?? $fullPlatePrice ?? 0.0)
        : round((float) $request->input('price'), 2);

      $item = DB::transaction(function () use ($request, $id, $existing, $uploadedFilename, $hasPlateOptions, $halfPlatePrice, $fullPlatePrice, $singlePrice) {
        return HomeMenu::persist([
          'name'              => trim((string) $request->input('name')),
          'price'             => $singlePrice,
          'has_plate_options' => $hasPlateOptions,
          'half_plate_price'  => $halfPlatePrice,
          'full_plate_price'  => $fullPlatePrice,
          'sort_order'        => (int) ($request->input('sort_order', 0) ?? 0),
          'status'            => (int) $request->input('status', 1),
          'image'             => $uploadedFilename ?? $existing?->image,
        ], $id);
      });

      if ($uploadedFilename && $oldImage && $oldImage !== $uploadedFilename) {
        $this->deleteStoredImage($oldImage);
      }

      return response()->json([
        'success' => true,
        'message' => __('response.success.' . ($id ? 'update' : 'create'), ['item' => 'Menu Item']),
        'value'   => $item->encodedId(),
      ]);
    } catch (Throwable $e) {
      if ($uploadedFilename) {
        $this->deleteStoredImage($uploadedFilename);
      }

      report($e);

      return response()->json([
        'success' => false,
        'message' => __('response.error.' . ($id ? 'update' : 'create'), ['item' => 'Menu Item']),
      ], 500);
    }
  }

  protected function deleteStoredImage(string $filename): void
  {
    Storage::disk('public')->delete([
      HomeMenu::UPLOAD_DIR . '/' . $filename,
      HomeMenu::UPLOAD_DIR . '/thumbnail/' . $filename,
    ]);
  }
}
