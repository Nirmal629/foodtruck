<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Vinkla\Hashids\Facades\Hashids;

class WebsitePopup extends Model
{
  use SoftDeletes;

  public const CACHE_KEY = 'frontend_website_popups';
  public const UPLOAD_DIR = 'uploads/website-popups';

  protected $fillable = [
    'title',
    'device_type',
    'image',
    'description',
    'button_text',
    'button_url',
    'duration_seconds',
    'status',
    'created_by',
    'updated_by',
    'deleted_by',
  ];

  protected $casts = [
    'duration_seconds' => 'integer',
    'status' => 'integer',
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

  public function scopeSearch(Builder $query, ?string $search): Builder
  {
    if (empty($search)) {
      return $query;
    }

    $term = trim($search);

    return $query->where(function (Builder $q) use ($term) {
      $q->where('title', 'like', "%{$term}%")
        ->orWhere('device_type', 'like', "%{$term}%")
        ->orWhere('description', 'like', "%{$term}%");
    });
  }

  public function getImageUrlAttribute(): ?string
  {
    if (!empty($this->image)) {
      $relativePath = self::UPLOAD_DIR . '/' . $this->image;
      if (File::exists(public_path($relativePath))) {
        return asset('public/' . $relativePath);
      }
    }

    return null;
  }

  public static function getActivePopupsForFrontend(): array
  {
    return Cache::remember(self::CACHE_KEY, now()->addHours(6), function () {
      $rows = self::query()
        ->active()
        ->orderByDesc('updated_at')
        ->orderByDesc('id')
        ->get();

      $web = $rows->firstWhere('device_type', 'web');
      $app = $rows->firstWhere('device_type', 'app');

      return [
        'web' => $web ? $web->toFrontendPayload() : null,
        'app' => $app ? $app->toFrontendPayload() : null,
      ];
    });
  }

  public static function sanitizeButtonUrl(?string $url): string
  {
    $trimmed = trim((string) ($url ?? ''));
    if ($trimmed === '' || $trimmed === '#') {
      return $trimmed;
    }

    return preg_match('#^(https?://|/(?!/))#i', $trimmed) === 1 ? $trimmed : '#';
  }

  public function toFrontendPayload(): array
  {
    return [
      'id' => (int) $this->id,
      'version' => optional($this->updated_at)->timestamp ?? time(),
      'title' => (string) $this->title,
      'device_type' => (string) $this->device_type,
      'image_url' => $this->image_url,
      'description' => (string) ($this->description ?? ''),
      'button_text' => trim((string) ($this->button_text ?? '')),
      'button_url' => self::sanitizeButtonUrl($this->button_url),
      'duration_seconds' => max(1, (int) ($this->duration_seconds ?: 30)),
    ];
  }

  protected static function deactivateSiblingPopups(string $deviceType, int $exceptId): void
  {
    self::query()
      ->where('device_type', $deviceType)
      ->where('id', '!=', $exceptId)
      ->where('status', 1)
      ->update(['status' => 0]);

    Cache::forget(self::CACHE_KEY);
  }

  public static function toggleStatus(int $id = 0): JsonResponse
  {
    $item = self::find($id);
    if (!$item) {
      return response()->json([
        'success' => false,
        'message' => __('response.not_found', ['item' => 'Website Popup']),
      ], 404);
    }

    $newStatus = (int) $item->status === 1 ? 0 : 1;
    $item->status = $newStatus;
    $item->updated_by = user('admin')?->id;
    $item->save();

    if ($newStatus === 1) {
      self::deactivateSiblingPopups((string) $item->device_type, (int) $item->id);
    } else {
      Cache::forget(self::CACHE_KEY);
    }

    return response()->json([
      'success' => true,
      'message' => __('response.success.update', ['item' => 'Popup Status']),
      'newStatus' => $item->status,
    ]);
  }

  public static function remove(int $id = 0): JsonResponse
  {
    $item = self::find($id);
    if (!$item) {
      return response()->json([
        'success' => false,
        'message' => __('response.not_found', ['item' => 'Website Popup']),
      ], 404);
    }

    $item->deleted_by = user('admin')?->id;
    $item->save();
    $item->delete();

    return response()->json([
      'success' => true,
      'message' => __('response.success.delete', ['item' => 'Website Popup']),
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
    } else {
      $item = self::create([
        ...$attributes,
        'created_by' => $adminId,
        'updated_by' => $adminId,
      ]);
    }

    if ((int) $item->status === 1) {
      self::deactivateSiblingPopups((string) $item->device_type, (int) $item->id);
    } else {
      Cache::forget(self::CACHE_KEY);
    }

    return $item;
  }

  public function encodedId(): string
  {
    return Hashids::encode($this->id);
  }
}
