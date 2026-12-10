<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Vinkla\Hashids\Facades\Hashids;

class Pincode extends Model
{
  protected $fillable = [
    'code',
    'estimate_days',
    'status',
  ];

  public static function scopeSearch($query, $search)
  {
    if (!$search) return;

    $query->where(function ($q) use ($search) {
      $q->where('code', 'like', "%$search%");
    });
  }

  public static function toggleStatus(int $id = 0): JsonResponse
  {
    $update = self::find($id);
    if (!$update)
      return response()->json(['success' => false, 'message' => __('response.not_found', ['item' => 'Pincode'])]);

    $update->status = $update->status == 1 ? 0 : 1;
    $update->save();

    return response()->json(['success' => true, 'message' => __('response.success.update', ['item' => 'Pincode Status']), 'newStatus' => $update->status]);
  }

  public static function store($data, string $id = '')
  {
    $result = self::updateOrCreate(['id' => $id], [
      'code'          => $data->code,
      'estimate_days' => $data->estimate_days,
    ])->id;
    if (!$result)
      return response()->json(['success' => false, 'message' => __('response.error' . ($id ? '.update' : '.create'), ['item' => 'Pincode'])]);

    return response()->json(['success' => true, 'message' => __('response.success.' . ($id ? 'update' : 'create'), ['item' => 'Pincode']), 'value' => Hashids::encode($result)]);
  }

  public static function remove(int $id = 0): JsonResponse
  {
    $pincode = self::find($id);
    if (!$pincode) {
      return response()->json(['success' => false, 'message' => __('response.not_found', ['item' => 'Pincode'])]);
    }

    $pincode->delete();

    return response()->json(['success' => true, 'message' => __('response.success.delete', ['item' => 'Pincode'])]);
  }

  public static function removeAll(): JsonResponse
  {
    $deleted = DB::transaction(fn() => self::query()->delete());
    if ($deleted <= 0) {
      return response()->json(['success' => false, 'message' => __('response.not_found', ['item' => 'Pincode'])]);
    }

    return response()->json(['success' => true, 'message' => __('response.success.delete', ['item' => 'All Pincode(s)'])]);
  }

  public static function removeMultiple(array $ids, string $successMessage = ''): JsonResponse
  {
    $cleanIds = array_values(array_unique(array_filter(array_map('intval', $ids), fn($id) => $id > 0)));
    if (empty($cleanIds)) {
      return response()->json(['success' => false, 'message' => __('response.not_found', ['item' => 'Pincode'])]);
    }

    $deleted = DB::transaction(function () use ($cleanIds) {
      $totalDeleted = 0;
      foreach (array_chunk($cleanIds, 500) as $chunk) {
        $totalDeleted += self::whereIn('id', $chunk)->delete();
      }
      return $totalDeleted;
    });

    if ($deleted <= 0) {
      return response()->json(['success' => false, 'message' => __('response.not_found', ['item' => 'Pincode'])]);
    }

    return response()->json([
      'success' => true,
      'message' => $successMessage !== '' ? $successMessage : __('response.success.delete', ['item' => 'Pincode']),
    ]);
  }
}
