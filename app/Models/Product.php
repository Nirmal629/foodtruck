<?php

namespace App\Models;

use App\Services\Backend\Product\ProductService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Vinkla\Hashids\Facades\Hashids;

class Product extends Model
{
  use SoftDeletes;

  public const CACHE_POPULAR_DISHES = 'frontend_popular_dishes';

  protected $fillable = [
    'category_id',
    'type',
    'name',
    'description',
    'product_details',
    'specifications',
    'care_maintenance',
    'warranty',
    'sku',
    'status',
    'is_popular',
    'created_by',
    'updated_by',
    'deleted_by',
  ];

  protected $casts = [
    'status'     => 'integer',
    'is_popular' => 'integer',
  ];

  protected static function booted(): void
  {
    $clearCache = static function () {
      Cache::forget(self::CACHE_POPULAR_DISHES);
      Cache::forget('frontend_menu_filter_categories');
    };

    static::saved($clearCache);
    static::deleted($clearCache);
    static::restored($clearCache);
  }

  public function category()
  {
    return $this->belongsTo(ProductCategory::class, 'category_id', 'id');
  }

  public function variants()
  {
    return $this->hasMany(ProductVariant::class, 'product_id');
  }

  public function primaryVariant()
  {
    return $this->hasOne(ProductVariant::class, 'product_id')->orderBy('id', 'asc');
  }

  public static function clearFrontendCaches(): void
  {
    Cache::forget(self::CACHE_POPULAR_DISHES);
    Cache::forget('frontend_menu_filter_categories');
  }

  public static function store($data, int $id = 0)
  {
    return app(ProductService::class)->saveDish($data, $id > 0 ? $id : null);
  }

  public static function remove($id)
  {
    $product = self::find($id);
    if (!$product) {
      return response()->json(['success' => false, 'message' => __('response.not_found', ['item' => 'Product'])]);
    }

    $adminId = user('admin')?->id ?? auth('admin')->id();
    $filesToDelete = [];

    DB::transaction(function () use ($product, $adminId, &$filesToDelete) {
      $variantIds = $product->variants()->pluck('id');

      if ($variantIds->isNotEmpty()) {
        $hasOrders = OrderProduct::whereIn('variant_id', $variantIds)->exists();

        if ($hasOrders) {
          foreach ($product->variants as $variant) {
            $variant->status = 0;
            $variant->sku = $variant->sku . '__del_' . $variant->id . '_' . time();
            $variant->deleted_by = $adminId;
            $variant->deleted_at = now();
            $variant->save();
          }
        } else {
          Cart::whereIn('product_variant_id', $variantIds)->delete();
          ProductFilter::where('product_id', $product->id)->delete();

          $variantImages = ProductVariantImages::whereIn('product_variant_id', $variantIds)->get();
          $galleryIds = $variantImages->pluck('media_gallery_id')->filter()->unique()->values();

          ProductVariantImages::whereIn('product_variant_id', $variantIds)->delete();
          ProductVariantAttribute::whereIn('product_variant_id', $variantIds)->delete();
          Inventory::whereIn('product_variant_id', $variantIds)->delete();
          ProductVariant::whereIn('id', $variantIds)->delete();

          foreach ($galleryIds as $galleryId) {
            $stillReferenced = ProductVariantImages::where('media_gallery_id', $galleryId)->exists();
            if (!$stillReferenced) {
              $gallery = MediaGallery::find($galleryId);
              if ($gallery && $gallery->file_name) {
                $filesToDelete[] = 'uploads/media/products/images/' . $gallery->file_name;
                $filesToDelete[] = 'uploads/media/products/images/thumbnail/' . $gallery->file_name;
              }
              $gallery?->delete();
            }
          }
        }
      }

      $product->status = 0;
      $product->sku = $product->sku . '__del_' . $product->id . '_' . time();
      $product->deleted_by = $adminId;
      $product->save();
      $product->delete();
    });

    if (!empty($filesToDelete)) {
      Storage::disk('public')->delete($filesToDelete);
    }

    self::clearFrontendCaches();

    return response()->json(['success' => true, 'message' => __('response.success.delete', ['item' => 'Product'])]);
  }

  public static function removeAll(): JsonResponse
  {
    $ids = self::pluck('id')->all();
    if (empty($ids)) {
      return response()->json(['success' => false, 'message' => __('response.not_found', ['item' => 'Product'])]);
    }

    foreach ($ids as $id) {
      $res = self::remove($id)->getData(true);
      if (empty($res['success'])) {
        return response()->json($res);
      }
    }

    return response()->json(['success' => true, 'message' => __('response.success.delete', ['item' => 'All Product(s)'])]);
  }

  public static function toggleStatus($id)
  {
    $update = self::find($id);

    if (!$update) {
      return response()->json(['success' => false, 'message' => __('response.not_found', ['item' => 'Product'])]);
    }

    $adminId = user('admin')?->id ?? auth('admin')->id();
    $newStatus = $update->status == 1 ? 0 : 1;

    DB::transaction(function () use ($update, $newStatus, $adminId) {
      $update->status = $newStatus;
      $update->updated_by = $adminId;
      $update->save();

      ProductVariant::where('product_id', $update->id)->update([
        'status'     => $newStatus,
        'updated_by' => $adminId,
      ]);
    });

    self::clearFrontendCaches();

    return response()->json([
      'success'   => true,
      'message'   => __('response.success.update', ['item' => 'Product Status']),
      'newStatus' => $update->status,
    ]);
  }

  public static function multiDestroy($ids)
  {
    foreach ($ids as $id) {
      $result = self::remove($id)->getData(true);
      if ($result['success'] === false) {
        return response()->json($result);
      }
    }

    return response()->json(['success' => true, 'message' => __('response.success.delete', ['item' => 'Product'])]);
  }

  public static function scopeSearch($query, $search)
  {
    if (empty($search)) {
      return $query;
    }

    $term = trim($search);

    return $query->where(function ($q) use ($term) {
      $q->where('name', 'like', '%' . $term . '%')
        ->orWhere('sku', 'like', '%' . $term . '%')
        ->orWhereHas('primaryVariant', function ($vq) use ($term) {
          $vq->where('name', 'like', '%' . $term . '%');
        })
        ->orWhereHas('category', function ($cq) use ($term) {
          $cq->where('title', 'like', '%' . $term . '%');
        });
    });
  }

  public function getDefaultImageAttribute()
  {
    return $this->variants()
      ->with(['images' => function ($query) {
        $query->where('is_default', 1)->with('gallery');
      }])
      ->get()
      ->pluck('images')
      ->flatten()
      ->pluck('gallery.file_name')
      ->filter()
      ->first();
  }
}
