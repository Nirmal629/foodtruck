<?php

namespace App\Services\Frontend;

use App\Models\Blog;
use App\Models\ProductVariant;
use Illuminate\Support\Str;

class SeoService
{
  private const NOINDEX_PATTERNS = [
    'signin*',
    'signup*',
    'verify-email*',
    'forgot-password*',
    'reset-password*',
    'cart*',
    'checkout*',
    'orders*',
    'order/*',
    'order-details/*',
    'order-confirmation/*',
    'order-tracking/*',
    'profile*',
    'edit-profile*',
    'address*',
    'wishlist*',
    'reward*',
    'saved-payment*',
    'change-password*',
    'admin*',
  ];

  public static function cleanText(?string $text, int $limit = 160): string
  {
    $plain = trim(preg_replace('/\s+/', ' ', strip_tags(html_entity_decode((string) $text, ENT_QUOTES, 'UTF-8'))));
    return $limit > 0 ? Str::limit($plain, $limit) : $plain;
  }

  public static function sanitizeBrandText(?string $text, string $brand = 'TingTong Thela'): string
  {
    $value = (string) $text;
    if ($value === '') {
      return '';
    }

    if (preg_match('/fortier|pharmaceutical|medical supplies|wellness products/i', $value)) {
      $value = preg_replace('/fortier\s*healthcare(\s*pvt\.?\s*ltd\.?)?/i', $brand, $value);
      $value = preg_replace('/\bfortier\b/i', $brand, $value);
      if (preg_match('/pharmaceutical|medical supplies|wellness products/i', $value)) {
        return '';
      }
    }

    return trim($value);
  }

  public static function buildMeta(array $input = []): array
  {
    $rawBrand = function_exists('siteName') ? siteName() : config('app.name', 'TingTong Thela');
    $brand = self::sanitizeBrandText($rawBrand, 'TingTong Thela') ?: 'TingTong Thela';
    $logo = function_exists('siteLogo') && siteLogo() ? siteLogo() : asset('public/favicon.ico');

    $titleInput = self::sanitizeBrandText(trim((string) ($input['meta_title'] ?? '')), $brand);
    if ($titleInput === '') {
      $rawTitle = self::sanitizeBrandText(trim((string) ($input['title'] ?? '')), $brand);
      if ($rawTitle === '') {
        $titleInput = $brand . ' — Fresh Street Food & Food Truck Specials';
      } elseif (str_contains(strtolower($rawTitle), strtolower($brand))) {
        $titleInput = $rawTitle;
      } else {
        $titleInput = $rawTitle . ' | ' . $brand;
      }
    }

    $descInput = self::sanitizeBrandText(self::cleanText($input['meta_description'] ?? ''), $brand);
    if ($descInput === '') {
      $descInput = self::cleanText($brand . ' — Freshly prepared street food, signature dishes, half & full plate specials, and fast delivery.', 160);
    }

    $keywords = self::sanitizeBrandText(self::cleanText($input['meta_keywords'] ?? '', 250), $brand);
    if ($keywords === '') {
      $keywords = $brand . ', food truck, street food, online food order, fresh snacks, fast delivery';
    }

    $isNoIndex = false;
    foreach (self::NOINDEX_PATTERNS as $pattern) {
      if (request()->is($pattern)) {
        $isNoIndex = true;
        break;
      }
    }

    return [
      'brand' => $brand,
      'title' => strip_tags($titleInput),
      'description' => $descInput,
      'keywords' => $keywords,
      'canonical' => url()->current(),
      'robots' => $input['robots'] ?? ($isNoIndex ? 'noindex, nofollow' : 'index, follow'),
      'og_type' => $input['og_type'] ?? 'website',
      'og_image' => !empty($input['og_image']) ? $input['og_image'] : $logo,
    ];
  }

  public static function websiteSchema(): array
  {
    $rawBrand = function_exists('siteName') ? siteName() : config('app.name', 'TingTong Thela');
    $brand = self::sanitizeBrandText($rawBrand, 'TingTong Thela') ?: 'TingTong Thela';

    return [
      '@context' => 'https://schema.org',
      '@type' => 'WebSite',
      'name' => $brand,
      'alternateName' => ['Ting Tong Thela', 'tingtongthela.in'],
      'url' => url('/'),
    ];
  }

  public static function organizationSchema(): array
  {
    $brand = function_exists('siteName') ? siteName() : config('app.name', 'TingTong Thela');
    $logo = function_exists('siteLogo') && siteLogo() ? siteLogo() : asset('public/favicon.ico');

    return [
      '@context' => 'https://schema.org',
      '@type' => 'FoodEstablishment',
      'name' => $brand,
      'url' => url('/'),
      'logo' => $logo,
      'servesCuisine' => 'Street Food, Fast Food, Indian Street Specials',
      'email' => config('app.support_email', 'support@tingtongthela.in'),
      'priceRange' => '₹',
    ];
  }

  public static function productSchema(ProductVariant $variant, float $averageRating = 0, int $totalRatings = 0): array
  {
    $brand = function_exists('siteName') ? siteName() : config('app.name', 'TingTong Thela');
    $name = $variant->name ?: ($variant->product?->name ?? 'Dish');
    $desc = self::cleanText($variant->product?->description ?? $variant->product?->product_details ?? '', 300);
    if ($desc === '') {
      $desc = "Order {$name} fresh from {$brand}.";
    }

    $imageFile = $variant->images->first()?->gallery?->file_name ?? null;
    $imageUrl = $imageFile
      ? asset('public/uploads/media/products/images/' . $imageFile)
      : (function_exists('siteLogo') && siteLogo() ? siteLogo() : asset('public/favicon.ico'));

    $inStock = ($variant->inventory?->quantity ?? 0) > 0;
    $availability = $inStock ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock';

    if (method_exists($variant, 'hasPlatePricing') && $variant->hasPlatePricing()) {
      $prices = array_values(array_filter([
        $variant->half_plate_price !== null ? (float) $variant->half_plate_price : null,
        $variant->full_plate_price !== null ? (float) $variant->full_plate_price : null,
      ], fn($p) => $p !== null));

      $offer = [
        '@type' => 'AggregateOffer',
        'priceCurrency' => 'INR',
        'lowPrice' => number_format(min($prices), 2, '.', ''),
        'highPrice' => number_format(max($prices), 2, '.', ''),
        'offerCount' => count($prices),
        'availability' => $availability,
        'url' => route('product.show', $variant->sku),
      ];
    } else {
      $promo = function_exists('findSalePrice') ? findSalePrice($variant->id) : null;
      $price = (float) ($promo['display_price'] ?? $variant->sale_price ?? $variant->regular_price ?? 0);
      $offer = [
        '@type' => 'Offer',
        'priceCurrency' => 'INR',
        'price' => number_format($price, 2, '.', ''),
        'availability' => $availability,
        'url' => route('product.show', $variant->sku),
      ];
    }

    $schema = [
      '@context' => 'https://schema.org',
      '@type' => 'Product',
      'name' => $name,
      'sku' => $variant->sku,
      'description' => $desc,
      'image' => [$imageUrl],
      'brand' => [
        '@type' => 'Brand',
        'name' => $brand,
      ],
      'offers' => $offer,
    ];

    if ($totalRatings > 0 && $averageRating > 0) {
      $schema['aggregateRating'] = [
        '@type' => 'AggregateRating',
        'ratingValue' => number_format($averageRating, 1, '.', ''),
        'reviewCount' => $totalRatings,
      ];
    }

    return $schema;
  }

  public static function blogSchema(Blog $blog): array
  {
    $brand = function_exists('siteName') ? siteName() : config('app.name', 'TingTong Thela');
    $logo = function_exists('siteLogo') && siteLogo() ? siteLogo() : asset('public/favicon.ico');
    $desc = self::cleanText($blog->meta_description ?? $blog->short_description ?? $blog->description ?? '', 200);

    return [
      '@context' => 'https://schema.org',
      '@type' => 'BlogPosting',
      'headline' => $blog->title,
      'description' => $desc,
      'image' => !empty($blog->image) ? asset('public/uploads/blogs/' . $blog->image) : $logo,
      'datePublished' => optional($blog->created_at)->toIso8601String(),
      'dateModified' => optional($blog->updated_at ?? $blog->created_at)->toIso8601String(),
      'publisher' => [
        '@type' => 'Organization',
        'name' => $brand,
        'logo' => [
          '@type' => 'ImageObject',
          'url' => $logo,
        ],
      ],
      'mainEntityOfPage' => url()->current(),
    ];
  }
}
