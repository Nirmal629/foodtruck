<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\CmsPage;
use App\Models\ProductVariant;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class SeoController extends Controller
{
  public function sitemap(): Response
  {
    $xml = Cache::remember('frontend_sitemap_xml', now()->addHours(1), function () {
      $urls = [
        ['loc' => url('/'), 'priority' => '1.0', 'changefreq' => 'daily', 'lastmod' => now()->toAtomString()],
        ['loc' => route('category.list'), 'priority' => '0.9', 'changefreq' => 'daily', 'lastmod' => now()->toAtomString()],
        ['loc' => route('blogs'), 'priority' => '0.8', 'changefreq' => 'weekly', 'lastmod' => now()->toAtomString()],
        ['loc' => route('stores'), 'priority' => '0.7', 'changefreq' => 'weekly', 'lastmod' => now()->toAtomString()],
      ];

      CmsPage::where('status', 1)
        ->whereNull('deleted_at')
        ->select(['slug', 'updated_at'])
        ->get()
        ->each(function ($page) use (&$urls) {
          if (!empty($page->slug)) {
            $urls[] = [
              'loc' => route('cms.page', $page->slug),
              'priority' => '0.7',
              'changefreq' => 'monthly',
              'lastmod' => optional($page->updated_at)->toAtomString() ?: now()->toAtomString(),
            ];
          }
        });

      ProductVariant::where('status', 1)
        ->whereHas('product', fn($q) => $q->where('status', 1)->whereNull('deleted_at'))
        ->select(['sku', 'updated_at'])
        ->orderByDesc('id')
        ->get()
        ->each(function ($variant) use (&$urls) {
          if (!empty($variant->sku) && !str_starts_with((string) $variant->sku, 'HM-')) {
            $urls[] = [
              'loc' => route('product.show', $variant->sku),
              'priority' => '0.85',
              'changefreq' => 'weekly',
              'lastmod' => optional($variant->updated_at)->toAtomString() ?: now()->toAtomString(),
            ];
          }
        });

      Blog::where('status', 1)
        ->whereNull('deleted_at')
        ->select(['slug', 'updated_at'])
        ->orderByDesc('id')
        ->get()
        ->each(function ($blog) use (&$urls) {
          if (!empty($blog->slug)) {
            $urls[] = [
              'loc' => route('blog.details', $blog->slug),
              'priority' => '0.75',
              'changefreq' => 'weekly',
              'lastmod' => optional($blog->updated_at)->toAtomString() ?: now()->toAtomString(),
            ];
          }
        });

      $itemsXml = '';
      foreach ($urls as $u) {
        $loc = htmlspecialchars($u['loc'], ENT_XML1 | ENT_QUOTES, 'UTF-8');
        $itemsXml .= "  <url>\n"
          . "    <loc>{$loc}</loc>\n"
          . "    <lastmod>{$u['lastmod']}</lastmod>\n"
          . "    <changefreq>{$u['changefreq']}</changefreq>\n"
          . "    <priority>{$u['priority']}</priority>\n"
          . "  </url>\n";
      }

      return "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n"
        . "<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n"
        . $itemsXml
        . "</urlset>\n";
    });

    return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
  }

  public function robots(): Response
  {
    $lines = [
      'User-agent: *',
      'Allow: /',
      'Disallow: /admin',
      'Disallow: /cart',
      'Disallow: /checkout',
      'Disallow: /profile',
      'Disallow: /orders',
      'Disallow: /signin',
      'Disallow: /signup',
      'Disallow: /verify-email',
      '',
      'Sitemap: ' . url('/sitemap.xml'),
    ];

    return response(implode("\n", $lines) . "\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
  }
}
