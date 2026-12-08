<?php

namespace App\Services\Backend\System;

use App\Models\Country;
use App\Models\Currency;
use App\Models\MailSetting;
use App\Models\PaymentSettings;
use App\Models\Roles;
use App\Models\SiteSetting;
use App\Models\State;
use App\Services\ImageUploadService;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SiteSettingsService
{
  public function __construct(protected ImageUploadService $imageUploadService) {}

  public function getSettingsData(): array
  {
    return [
      'pageTitle' => 'Store Settings',
      'paymentSettings' => PaymentSettings::all(),
      'mail' => MailSetting::first(),
      'settings' => SiteSetting::all()->keyBy('key')->map(fn($item) => $item['value'])->toArray(),
      'country' => Country::all(),
      'stateList' => State::where('country_id', config('defaults.country_id'))->get(),
      'currencies' => Currency::orderBy('name', 'asc')->get(),
      'roles' => Roles::where('status', 1)->get()
    ];
  }

  public function storeSettings(array $validated)
  {
    return SiteSetting::store($validated);
  }

  public function uploadLogo($image, string $folderName, string $imageType, string $oldKey = 'site_logo')
  {
    $existing = SiteSetting::where('key', $oldKey)->value('value');

    $folder = "uploads/{$folderName}/{$imageType}";
    if (!Storage::disk('public')->exists($folder)) {
      Storage::disk('public')->makeDirectory($folder);
    }

    // Store exact uploaded file to preserve 100% original resolution and clarity
    $ext = strtolower($image->getClientOriginalExtension() ?: $image->guessExtension() ?: 'png');
    $filename = uniqid('logo_', true) . '_' . Str::random(4) . '.' . $ext;
    $storedPath = Storage::disk('public')->putFileAs($folder, $image, $filename);

    if (!$storedPath) {
      return response()->json([
        'success' => false,
        'message' => 'Failed to save uploaded logo.',
      ], 500);
    }

    if ($existing && $existing !== $filename) {
      $oldPath = "{$folder}/{$existing}";
      if (Storage::disk('public')->exists($oldPath)) {
        Storage::disk('public')->delete($oldPath);
      }
    }

    SiteSetting::updateOrCreate(
      ['key' => $oldKey],
      ['key' => $oldKey, 'value' => $filename, 'updated_by' => user('admin')->id]
    );

    return response()->json([
      'success' => true,
      'message' => __('response.success.update', ['item' => 'Store Logo']),
      'path' => asset('public/' . $folder . '/' . $filename),
    ]);
  }

  public function updateMailConfig(array $params)
  {
    $success = MailSetting::updateMailConfig($params);
    return response()->json([
      'success' => $success,
      'message' => __(
        $success ? 'response.success.update' : 'response.error.update',
        ['item' => 'Mail Setting']
      )
    ]);
  }
}
