<?php

namespace App\Services\Backend\ContentManage;

use App\Models\WebsitePopup;
use App\Services\Backend\BaseFormService;
use App\Services\ImageUploadService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Throwable;

class WebsitePopupService extends BaseFormService
{
  public function __construct(protected ImageUploadService $imageUploadService)
  {
    parent::__construct(WebsitePopup::class, 'Website Popup', 'websitePopup');
  }

  public function getCreateData(): array
  {
    $base = $this->getBaseCreateData();
    $base['websitePopup']->device_type = 'web';
    $base['websitePopup']->duration_seconds = 30;
    $base['websitePopup']->status = 1;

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
    $existing = $id ? WebsitePopup::findOrFail($id) : null;
    $oldImage = $existing?->image;
    $uploadedFilename = null;

    try {
      if ($request->hasFile('image')) {
        $upload = $this->imageUploadService->uploadImage(
          $request->file('image'),
          'website-popups',
          '',
          false
        );

        if (empty($upload['filename'])) {
          return response()->json([
            'success' => false,
            'message' => 'Failed to process uploaded popup image.',
          ], 500);
        }

        $uploadedFilename = $upload['filename'];
      }

      $item = DB::transaction(function () use ($request, $id, $existing, $uploadedFilename) {
        return WebsitePopup::persist([
          'title'            => trim((string) $request->input('title')),
          'device_type'      => in_array($request->input('device_type'), ['web', 'app'], true) ? $request->input('device_type') : 'web',
          'duration_seconds' => max(5, (int) ($request->input('duration_seconds') ?: 30)),
          'status'           => (int) $request->input('status', 1),
          'button_text'      => null,
          'button_url'       => null,
          'description'      => null,
          'image'            => $uploadedFilename ?? $existing?->image,
        ], $id);
      });

      if ($uploadedFilename && $oldImage && $oldImage !== $uploadedFilename) {
        $this->deleteStoredImage($oldImage);
      }

      return response()->json([
        'success' => true,
        'message' => __('response.success.' . ($id ? 'update' : 'create'), ['item' => 'Website Popup']),
        'value'   => $item->encodedId(),
      ]);
    } catch (Throwable $e) {
      if ($uploadedFilename) {
        $this->deleteStoredImage($uploadedFilename);
      }

      report($e);

      return response()->json([
        'success' => false,
        'message' => __('response.error.' . ($id ? 'update' : 'create'), ['item' => 'Website Popup']),
      ], 500);
    }
  }

  protected function deleteStoredImage(string $filename): void
  {
    $path = public_path(WebsitePopup::UPLOAD_DIR . '/' . $filename);
    if (File::exists($path)) {
      File::delete($path);
    }
  }
}
