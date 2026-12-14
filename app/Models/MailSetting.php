<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class MailSetting extends Model
{
  public const CACHE_KEY = 'active_mail_settings_v1';

  protected $fillable = [
    'mail_mailer',
    'mail_host',
    'mail_port',
    'mail_username',
    'mail_password',
    'mail_encryption',
    'mail_from_address',
    'mail_from_name',
  ];

  protected static function booted(): void
  {
    $clearCache = static fn() => Cache::forget(self::CACHE_KEY);
    static::saved($clearCache);
    static::deleted($clearCache);
  }

  public static function getCached(): ?self
  {
    return Cache::remember(self::CACHE_KEY, now()->addMinutes(10), static fn() => self::first());
  }

  public static function updateMailConfig($data): bool
  {
    $id = self::value('id');
    $model = self::updateOrCreate(['id' => $id], $data);
    Cache::forget(self::CACHE_KEY);

    return $model ? true : false;
  }
}
