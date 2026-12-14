<?php

namespace App\Services\Backend\Product;

use App\Models\Inventory;
use App\Models\MediaGallery;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\ProductVariantImages;
use App\Services\Backend\BaseFormService;
use App\Services\ImageUploadService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;
use Vinkla\Hashids\Facades\Hashids;

class ProductService extends BaseFormService
{
  public function __construct(
    protected ImageUploadService $imageUploadService,
    string $modelClass = Product::class,
    string $displayName = 'Dish / Product',
    string $variableName = 'product'
  ) {
    parent::__construct($modelClass, $displayName, $variableName);
  }

  /**
   * Prepare data for direct single-form dish create page (zero extra category/attribute queries).
   */
  public function getCreateData(): array
  {
    $base = $this->getBaseCreateData();
    $base['product']->status = 1;
    $base['product']->is_popular = 1;

    return [
      ...$base,
      'primaryVariant' => new ProductVariant([
        'regular_price'     => '',
        'sale_price'        => '',
        'has_plate_options' => false,
        'half_plate_price'  => '',
        'full_plate_price'  => '',
      ]),
      'inventory'      => new Inventory([
        'quantity'             => 100,
        'max_selling_quantity' => 0,
      ]),
      'galleryImages'  => collect(),
    ];
  }

  /**
   * Prepare data for direct single-form dish edit page.
   */
  public function getEditData(string $id): array
  {
    $product = Product::with([
      'primaryVariant.inventory',
      'primaryVariant.images' => fn($q) => $q->orderByDesc('is_default')->orderBy('id')->with('gallery'),
    ])->findOrFail($id);

    $variant = $product->primaryVariant;

    return [
      'cardHeader'     => 'Edit ' . $this->name,
      'product'        => $product,
      'primaryVariant' => $variant ?? new ProductVariant(),
      'inventory'      => $variant?->inventory ?? new Inventory(['quantity' => 0, 'max_selling_quantity' => 0]),
      'galleryImages'  => $variant?->images ?? collect(),
    ];
  }

  /**
   * Save or update a dish (Product + Primary Variant + Inventory + WebP Images) atomically.
   */
  public function saveDish(Request $request, ?int $id = null): JsonResponse
  {
    $adminId = user('admin')?->id;
    $existingProduct = $id ? Product::with('primaryVariant')->findOrFail($id) : null;
    $uploadedFiles = [];
    $filesToDeleteAfterCommit = [];

    try {
      if ($request->hasFile('product_images')) {
        foreach ((array) $request->file('product_images') as $file) {
          if (!$file || !$file->isValid()) {
            continue;
          }

          $upload = $this->imageUploadService->uploadImage($file, 'media/products', 'images', true);
          if (empty($upload['filename'])) {
            throw new \RuntimeException('Failed to convert uploaded dish image.');
          }

          $uploadedFiles[] = [
            'filename'  => $upload['filename'],
            'mime_type' => $file->getMimeType() ?: 'image/webp',
          ];
        }
      }

      $product = DB::transaction(function () use (
        $request,
        $id,
        $adminId,
        $existingProduct,
        $uploadedFiles,
        &$filesToDeleteAfterCommit
      ) {
        $name = trim((string) $request->input('product_name'));
        $sku = strtoupper(trim((string) $request->input('SKU')));
        if ($sku === '') {
          $sku = strtoupper(Str::slug($name, '-')) . '-' . Str::upper(Str::random(4));
        }

        $status = (int) $request->input('status', 1);
        $isPopular = $request->has('is_popular') ? (int) $request->input('is_popular') : 0;

        if ($existingProduct) {
          $existingProduct->fill([
            'name'            => $name,
            'sku'             => $sku,
            'type'            => 'simple',
            'category_id'     => $existingProduct->category_id,
            'description'     => trim((string) $request->input('product_desc', '')),
            'product_details' => trim((string) $request->input('product_details', '')),
            'status'          => $status,
            'is_popular'      => $isPopular,
            'updated_by'      => $adminId,
          ]);
          $existingProduct->save();
          $product = $existingProduct;
        } else {
          $product = Product::create([
            'name'            => $name,
            'sku'             => $sku,
            'type'            => 'simple',
            'category_id'     => null,
            'description'     => trim((string) $request->input('product_desc', '')),
            'product_details' => trim((string) $request->input('product_details', '')),
            'status'          => $status,
            'is_popular'      => $isPopular,
            'created_by'      => $adminId,
            'updated_by'      => $adminId,
          ]);
        }

        $subtitle = trim((string) $request->input('subtitle', ''));
        $variantName = $subtitle !== '' ? $subtitle : $name;
        $hasPlateOptions = $request->boolean('has_plate_options') ? 1 : 0;

        if ($hasPlateOptions === 1) {
          $halfPlatePrice = round((float) $request->input('half_plate_price', 0), 2);
          $fullPlatePrice = round((float) $request->input('full_plate_price', 0), 2);
          $regularPrice = $fullPlatePrice > 0 ? $fullPlatePrice : $halfPlatePrice;
          $salePrice = null;
        } else {
          $halfPlatePrice = null;
          $fullPlatePrice = null;
          $regularPrice = round((float) $request->input('regular_price', 0), 2);
          $rawSale = $request->input('sale_price');
          $salePrice = ($rawSale !== null && $rawSale !== '') ? round((float) $rawSale, 2) : null;
        }

        $variant = $existingProduct?->primaryVariant;
        if ($variant) {
          $variant->fill([
            'name'              => $variantName,
            'sku'               => $sku,
            'regular_price'     => $regularPrice,
            'sale_price'        => $salePrice,
            'has_plate_options' => $hasPlateOptions,
            'half_plate_price'  => $halfPlatePrice,
            'full_plate_price'  => $fullPlatePrice,
            'status'            => $status,
            'updated_by'        => $adminId,
          ]);
          $variant->save();
        } else {
          $variant = ProductVariant::create([
            'product_id'        => $product->id,
            'name'              => $variantName,
            'sku'               => $sku,
            'regular_price'     => $regularPrice,
            'sale_price'        => $salePrice,
            'has_plate_options' => $hasPlateOptions,
            'half_plate_price'  => $halfPlatePrice,
            'full_plate_price'  => $fullPlatePrice,
            'status'            => $status,
            'created_by'        => $adminId,
            'updated_by'        => $adminId,
          ]);
        }

        $stock = (int) $request->input('stock', 100);
        $maxSellingQty = (int) ($request->input('max_selling_quantity', 0) ?? 0);

        $existingInventory = Inventory::where('product_id', $product->id)
          ->where('product_variant_id', $variant->id)
          ->first();
        $oldStock = $existingInventory?->quantity ?? 0;

        $inventory = Inventory::updateOrCreate(
          ['product_id' => $product->id, 'product_variant_id' => $variant->id],
          [
            'quantity'             => $stock,
            'threshold'            => $existingInventory?->threshold ?? 0,
            'max_selling_quantity' => $maxSellingQty,
            'alert_role_id'        => user('admin')?->role_id,
            'created_by'           => $existingInventory?->created_by ?? $adminId,
            'updated_by'           => $adminId,
          ]
        );

        if (!$existingInventory || $oldStock !== $stock) {
          $inventory->inventoryHistories()->create([
            'old_stock'  => $oldStock,
            'new_stock'  => $stock,
            'created_by' => $adminId,
            'updated_by' => $adminId,
          ]);
        }

        // Handle removal of deleted existing images on Edit
        $removeIds = collect((array) $request->input('remove_image_ids', []))
          ->map(static fn($h) => Hashids::decode((string) $h)[0] ?? null)
          ->filter()
          ->all();

        if (!empty($removeIds)) {
          $toRemove = ProductVariantImages::where('product_variant_id', $variant->id)
            ->whereIn('id', $removeIds)
            ->with('gallery')
            ->get();

          $galleryIdsToCheck = $toRemove->pluck('media_gallery_id')->filter()->unique()->values();
          ProductVariantImages::where('product_variant_id', $variant->id)
            ->whereIn('id', $removeIds)
            ->delete();

          foreach ($galleryIdsToCheck as $galleryId) {
            if (!ProductVariantImages::where('media_gallery_id', $galleryId)->exists()) {
              $gallery = MediaGallery::find($galleryId);
              if ($gallery && $gallery->file_name) {
                $filesToDeleteAfterCommit[] = 'uploads/media/products/images/' . $gallery->file_name;
                $filesToDeleteAfterCommit[] = 'uploads/media/products/images/thumbnail/' . $gallery->file_name;
              }
              $gallery?->delete();
            }
          }
        }

        // Insert newly uploaded WebP images
        $defaultNewIndex = $request->filled('default_image_index')
          ? (int) $request->input('default_image_index')
          : null;
        $existingDefaultHash = trim((string) $request->input('existing_default_image_id', ''));
        $existingDefaultId = $existingDefaultHash !== '' ? (Hashids::decode($existingDefaultHash)[0] ?? null) : null;

        if (!empty($uploadedFiles)) {
          $alreadyHasDefault = ProductVariantImages::where('product_variant_id', $variant->id)
            ->where('is_default', 1)
            ->exists();

          $shouldMakeNewDefault = $defaultNewIndex !== null || (!$alreadyHasDefault && !$existingDefaultId);
          $targetNewIdx = $defaultNewIndex ?? 0;

          if ($shouldMakeNewDefault) {
            ProductVariantImages::where('product_variant_id', $variant->id)->update(['is_default' => 0]);
          }

          foreach ($uploadedFiles as $idx => $uploaded) {
            $galleryId = MediaGallery::create([
              'title'      => $name,
              'file_name'  => $uploaded['filename'],
              'file_type'  => $uploaded['mime_type'],
              'created_by' => $adminId,
            ])->id;

            $isDefault = ($shouldMakeNewDefault && $idx === $targetNewIdx) ? 1 : 0;

            ProductVariantImages::create([
              'product_variant_id' => $variant->id,
              'media_gallery_id'   => $galleryId,
              'is_default'         => $isDefault,
              'created_by'         => $adminId,
            ]);
          }
        } elseif ($existingDefaultId) {
          $ownsImage = ProductVariantImages::where('product_variant_id', $variant->id)
            ->where('id', $existingDefaultId)
            ->exists();
          if ($ownsImage) {
            ProductVariantImages::where('product_variant_id', $variant->id)->update(['is_default' => 0]);
            ProductVariantImages::where('id', $existingDefaultId)->update(['is_default' => 1]);
          }
        }

        // Guarantee at least one default image exists if images remain
        $hasDefaultNow = ProductVariantImages::where('product_variant_id', $variant->id)
          ->where('is_default', 1)
          ->exists();
        if (!$hasDefaultNow) {
          $firstImg = ProductVariantImages::where('product_variant_id', $variant->id)->orderBy('id')->first();
          if ($firstImg) {
            $firstImg->update(['is_default' => 1]);
          }
        }

        return $product;
      });

      if (!empty($filesToDeleteAfterCommit)) {
        Storage::disk('public')->delete($filesToDeleteAfterCommit);
      }

      Product::clearFrontendCaches();

      return response()->json([
        'success' => true,
        'message' => __('response.success.' . ($id ? 'update' : 'create'), ['item' => 'Dish']),
        'value'   => Hashids::encode($product->id),
      ]);
    } catch (Throwable $e) {
      if (!empty($uploadedFiles)) {
        $cleanup = [];
        foreach ($uploadedFiles as $u) {
          $cleanup[] = 'uploads/media/products/images/' . $u['filename'];
          $cleanup[] = 'uploads/media/products/images/thumbnail/' . $u['filename'];
        }
        Storage::disk('public')->delete($cleanup);
      }

      report($e);

      return response()->json([
        'success' => false,
        'message' => __('response.error.' . ($id ? 'update' : 'create'), ['item' => 'Dish']),
      ], 500);
    }
  }
}
