<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Vinkla\Hashids\Facades\Hashids;

class HomeMenu extends Model
{
  use HasFactory, SoftDeletes;

  public const CACHE_KEY = 'frontend_home_menus';
  public const UPLOAD_DIR = 'uploads/home-menus';

  protected $fillable = [
    'name',
    'price',
    'has_plate_options',
    'half_plate_price',
    'full_plate_price',
    'image',
    'sort_order',
    'status',
    'created_by',
    'updated_by',
    'deleted_by',
  ];

  protected $casts = [
    'price'             => 'float',
    'has_plate_options' => 'boolean',
    'half_plate_price'  => 'float',
    'full_plate_price'  => 'float',
    'sort_order'        => 'integer',
    'status'            => 'integer',
  ];

  protected static function booted(): void
  {
    $clearCache = static fn() => Cache::forget(self::CACHE_KEY);

    static::saved($clearCache);
    static::deleted($clearCache);
    static::restored($clearCache);
  }

  public function scopeActive(Builder $query): Builder
  {
    return $query->where('status', 1);
  }

  public function scopeOrdered(Builder $query): Builder
  {
    return $query->orderBy('sort_order', 'asc')->orderBy('id', 'asc');
  }

  public function scopeSearch(Builder $query, ?string $search): Builder
  {
    if (empty($search)) {
      return $query;
    }

    $term = trim($search);

    return $query->where(function (Builder $q) use ($term) {
      $q->where('name', 'like', "%{$term}%")
        ->orWhere('price', 'like', "%{$term}%");
    });
  }

  public function getImageUrlAttribute(): string
  {
    if (!empty($this->image)) {
      $relativePath = self::UPLOAD_DIR . '/' . $this->image;
      if (File::exists(public_path($relativePath))) {
        return asset('public/' . $relativePath);
      }
    }

    return asset('public/frontend/assets/img/default_thumb.jpg');
  }

  public function getThumbnailUrlAttribute(): string
  {
    if (!empty($this->image)) {
      $thumbPath = self::UPLOAD_DIR . '/thumbnail/' . $this->image;
      if (File::exists(public_path($thumbPath))) {
        return asset('public/' . $thumbPath);
      }
    }

    return $this->image_url;
  }

  public function hasPlateOptions(): bool
  {
    return (bool) $this->has_plate_options
      && ($this->half_plate_price !== null || $this->full_plate_price !== null);
  }

  public function formatAmount(float $amount, string $symbol = '₹', string $position = 'left'): string
  {
    $formatted = fmod($amount, 1.0) === 0.0
      ? number_format($amount, 0)
      : number_format($amount, 2);

    return $position === 'right'
      ? "{$formatted} {$symbol}"
      : "{$symbol}{$formatted}";
  }

  public function formatPrice(string $symbol = '₹', string $position = 'left'): string
  {
    return $this->formatAmount((float) $this->price, $symbol, $position);
  }

  public function formatHalfPrice(string $symbol = '₹', string $position = 'left'): ?string
  {
    if ($this->half_plate_price === null) {
      return null;
    }

    return $this->formatAmount((float) $this->half_plate_price, $symbol, $position);
  }

  public function formatFullPrice(string $symbol = '₹', string $position = 'left'): ?string
  {
    if ($this->full_plate_price === null) {
      return null;
    }

    return $this->formatAmount((float) $this->full_plate_price, $symbol, $position);
  }

  /**
   * Split dish name into two visually balanced lines for the circular slider card.
   *
   * @return array{0: string, 1: string}
   */
  public function twoLineParts(): array
  {
    $name = trim(preg_replace('/\s+/', ' ', (string) $this->name));
    if ($name === '') {
      return ['', ''];
    }

    $words = explode(' ', $name);
    if (count($words) === 1) {
      return [$words[0], ''];
    }

    if (count($words) === 2) {
      return [$words[0], $words[1]];
    }

    $totalLength = Str::length($name);
    $bestSplitIndex = 1;
    $bestDiff = PHP_INT_MAX;

    $wordCount = count($words);
    for ($i = 1; $i < $wordCount; $i++) {
      $left = implode(' ', array_slice($words, 0, $i));
      $right = implode(' ', array_slice($words, $i));
      $diff = abs(Str::length($left) - Str::length($right));

      if ($diff < $bestDiff && Str::length($left) >= 3 && Str::length($right) >= 2) {
        $bestDiff = $diff;
        $bestSplitIndex = $i;
      }
    }

    // Prefer keeping the first line balanced around half of total length
    if ($totalLength > 0) {
      return [
        implode(' ', array_slice($words, 0, $bestSplitIndex)),
        implode(' ', array_slice($words, $bestSplitIndex)),
      ];
    }

    return [$name, ''];
  }

  public static function getActiveForHome()
  {
    return Cache::remember(self::CACHE_KEY, now()->addHours(6), function () {
      return self::query()
        ->active()
        ->ordered()
        ->get([
          'id',
          'name',
          'price',
          'has_plate_options',
          'half_plate_price',
          'full_plate_price',
          'image',
          'sort_order',
        ]);
    });
  }

  public static function toggleStatus(int $id = 0): JsonResponse
  {
    $item = self::find($id);
    if (!$item) {
      return response()->json([
        'success' => false,
        'message' => __('response.not_found', ['item' => 'Menu Item']),
      ], 404);
    }

    $item->status = $item->status === 1 ? 0 : 1;
    $item->updated_by = user('admin')?->id;
    $item->save();

    return response()->json([
      'success'   => true,
      'message'   => __('response.success.update', ['item' => 'Menu Item Status']),
      'newStatus' => $item->status,
    ]);
  }

  public static function remove(int $id = 0): JsonResponse
  {
    $item = self::find($id);
    if (!$item) {
      return response()->json([
        'success' => false,
        'message' => __('response.not_found', ['item' => 'Menu Item']),
      ], 404);
    }

    $item->deleted_by = user('admin')?->id;
    $item->save();
    $item->delete();

    return response()->json([
      'success' => true,
      'message' => __('response.success.delete', ['item' => 'Menu Item']),
    ]);
  }

  public static function persist(array $attributes, ?int $id = null): self
  {
    $adminId = user('admin')?->id;

    if ($id) {
      $item = self::findOrFail($id);
      $item->fill($attributes);
      $item->updated_by = $adminId;
      $item->save();

      return $item;
    }

    return self::create([
      ...$attributes,
      'created_by' => $adminId,
      'updated_by' => $adminId,
    ]);
  }

  public function encodedId(): string
  {
    return Hashids::encode($this->id);
  }

  /**
   * Resolve or create a linked ProductVariant & Inventory so a HomeMenu dish
   * works seamlessly through Cart, Checkout, and Order workflows.
   */
  public function resolveCartVariant(): ProductVariant
  {
    return DB::transaction(function () {
      $productSku = 'HM-PROD-' . $this->id;
      $variantSku = 'HM-' . $this->id;

      $categoryId = (int) (ProductCategory::query()->where('status', 1)->value('id')
        ?? ProductCategory::query()->value('id')
        ?? 1);

      $product = Product::withTrashed()->firstOrCreate(
        ['sku' => $productSku],
        [
          'category_id' => $categoryId,
          'type' => 1,
          'name' => $this->name,
          'status' => 0,
          'is_popular' => 0,
        ]
      );
      if ($product->trashed()) {
        $product->restore();
      }
      if ($product->name !== $this->name) {
        $product->name = $this->name;
        $product->save();
      }

      $hasPlate = $this->hasPlateOptions();
      $basePrice = $hasPlate
        ? (float) ($this->half_plate_price ?? $this->full_plate_price ?? $this->price)
        : (float) $this->price;

      $variant = ProductVariant::firstOrCreate(
        ['sku' => $variantSku],
        [
          'product_id' => $product->id,
          'name' => $this->name,
          'regular_price' => $basePrice,
          'sale_price' => $basePrice,
          'has_plate_options' => $hasPlate ? 1 : 0,
          'half_plate_price' => $hasPlate ? $this->half_plate_price : null,
          'full_plate_price' => $hasPlate ? $this->full_plate_price : null,
          'status' => 1,
        ]
      );

      $variant->fill([
        'product_id' => $product->id,
        'name' => $this->name,
        'regular_price' => $basePrice,
        'sale_price' => $basePrice,
        'has_plate_options' => $hasPlate ? 1 : 0,
        'half_plate_price' => $hasPlate ? $this->half_plate_price : null,
        'full_plate_price' => $hasPlate ? $this->full_plate_price : null,
        'status' => 1,
      ])->save();

      Inventory::firstOrCreate(
        ['product_id' => $product->id, 'product_variant_id' => $variant->id],
        ['quantity' => 9999, 'threshold' => 10, 'max_selling_quantity' => 0]
      );

      return $variant;
    });
  }
}
