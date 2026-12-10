<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Vinkla\Hashids\Facades\Hashids;

class FoodTruckVideo extends Model
{
  use HasFactory, SoftDeletes;

  public const CACHE_KEY = 'frontend_food_truck_videos';
  public const UPLOAD_DIR = 'uploads/food-truck-videos';

  protected $fillable = [
    'badge',
    'tag',
    'title',
    'description',
    'video',
    'poster',
    'sort_order',
    'status',
    'created_by',
    'updated_by',
    'deleted_by',
  ];

  protected $casts = [
    'sort_order' => 'integer',
    'status'     => 'integer',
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
      $q->where('title', 'like', "%{$term}%")
        ->orWhere('badge', 'like', "%{$term}%")
        ->orWhere('tag', 'like', "%{$term}%")
        ->orWhere('description', 'like', "%{$term}%");
    });
  }

  public function getVideoUrlAttribute(): string
  {
    if (!empty($this->video)) {
      $relativePath = str_contains($this->video, '/')
        ? ltrim($this->video, '/')
        : self::UPLOAD_DIR . '/' . $this->video;

      if (File::exists(public_path($relativePath))) {
        return asset('public/' . $relativePath);
      }
    }

    return '';
  }

  public function getPosterUrlAttribute(): string
  {
    if (!empty($this->poster)) {
      $relativePath = str_contains($this->poster, '/')
        ? ltrim($this->poster, '/')
        : self::UPLOAD_DIR . '/' . $this->poster;

      if (File::exists(public_path($relativePath))) {
        return asset('public/' . $relativePath);
      }
    }

    return asset('public/frontend/assets/img/default_thumb.jpg');
  }

  public function getPosterThumbnailUrlAttribute(): string
  {
    if (!empty($this->poster) && !str_contains($this->poster, '/')) {
      $thumbPath = self::UPLOAD_DIR . '/thumbnail/' . $this->poster;
      if (File::exists(public_path($thumbPath))) {
        return asset('public/' . $thumbPath);
      }
    }

    return $this->poster_url;
  }

  public function toFrontendArray(): array
  {
    return [
      'id'     => 'video-' . $this->id,
      'badge'  => $this->badge,
      'tag'    => $this->tag,
      'title'  => $this->title,
      'desc'   => $this->description,
      'video'  => $this->video_url,
      'poster' => $this->poster_url,
    ];
  }

  public static function getActiveForHome()
  {
    return Cache::remember(self::CACHE_KEY, now()->addHours(6), function () {
      return self::query()
        ->active()
        ->ordered()
        ->get(['id', 'badge', 'tag', 'title', 'description', 'video', 'poster', 'sort_order']);
    });
  }

  public static function toggleStatus(int $id = 0): JsonResponse
  {
    $item = self::find($id);
    if (!$item) {
      return response()->json([
        'success' => false,
        'message' => __('response.not_found', ['item' => 'Food Truck Video']),
      ], 404);
    }

    $item->status = $item->status === 1 ? 0 : 1;
    $item->updated_by = user('admin')?->id;
    $item->save();

    return response()->json([
      'success'   => true,
      'message'   => __('response.success.update', ['item' => 'Video Status']),
      'newStatus' => $item->status,
    ]);
  }

  public static function remove(int $id = 0): JsonResponse
  {
    $item = self::find($id);
    if (!$item) {
      return response()->json([
        'success' => false,
        'message' => __('response.not_found', ['item' => 'Food Truck Video']),
      ], 404);
    }

    $item->deleted_by = user('admin')?->id;
    $item->save();
    $item->delete();

    return response()->json([
      'success' => true,
      'message' => __('response.success.delete', ['item' => 'Food Truck Video']),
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
}
