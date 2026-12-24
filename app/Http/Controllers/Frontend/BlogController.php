<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Services\Frontend\BlogService;
use App\Services\Frontend\SeoService;
use Illuminate\Contracts\View\View;

class BlogController extends Controller
{
  function __construct(protected BlogService $blogService) {}
  public function index(): View | \Illuminate\Http\JsonResponse
  {
    $filters = request()->only(['from_date', 'to_date', 'search']);
    $data    = $this->blogService->getBlogs($filters);

    if (request()->ajax() || request()->wantsJson()) {
        $html = view('frontend.pages.blog.blog-list', $data)->render();
        return response()->json([
            'html' => $html,
        ]);
    }

    $brand = SeoService::sanitizeBrandText(siteName(), 'TingTong Thela') ?: 'TingTong Thela';
    $pageSettings = json_decode($data['page']->settings ?? '{}', true) ?: [];
    $rawPageTitle = trim((string) ($data['page']->title ?? ''));
    $pageHeading = ($rawPageTitle !== '' && strcasecmp($rawPageTitle, 'Blogs') !== 0) ? $rawPageTitle : 'News & Blogs';
    $rawDesc = SeoService::cleanText($pageSettings['content'] ?? '', 160);
    if ($rawDesc === '' || strcasecmp($rawDesc, 'test') === 0) {
        $rawDesc = "Explore behind-the-scenes food truck stories, chef specials, recipes, and updates from {$brand}.";
    }
    $blogBannerImg = !empty($pageSettings['image']) ? asset(config('defaults.banner_image_path') . $pageSettings['image']) : null;

    $data['title'] = $pageHeading;
    $data['meta_title'] = "{$pageHeading} | {$brand}";
    $data['meta_description'] = $rawDesc;
    $data['meta_keywords'] = "news, blogs, street food stories, chef specials, {$brand}";
    $data['og_image'] = $blogBannerImg;
    $data['seoSchemas'] = [[
        '@context' => 'https://schema.org',
        '@type' => 'Blog',
        'name' => "{$pageHeading} — {$brand}",
        'description' => $rawDesc,
        'url' => route('blogs'),
    ]];

    return view('frontend.pages.blog.index', $data);
  }

  public function blogDetails(?string $slug): View
  {
    $data = $this->blogService->getBlogDetails($slug);
    if (!empty($data['blog'])) {
      $blog = $data['blog'];
      $brand = SeoService::sanitizeBrandText(siteName(), 'TingTong Thela') ?: 'TingTong Thela';
      $blogDesc = SeoService::cleanText($blog->meta_description ?? $blog->short_description ?? $blog->description ?? '', 160);
      if ($blogDesc === '') {
        $blogDesc = "Read {$blog->title} on {$brand} News & Blogs.";
      }

      $data['title'] = $blog->title;
      $data['meta_title'] = !empty($blog->meta_title) ? $blog->meta_title : "{$blog->title} | {$brand}";
      $data['meta_description'] = $blogDesc;
      $data['meta_keywords'] = !empty($blog->meta_keywords) ? $blog->meta_keywords : "{$blog->title}, blog, {$brand}";
      $data['og_type'] = 'article';
      $data['og_image'] = !empty($blog->image) ? asset('public/uploads/blogs/' . $blog->image) : null;
      $data['seoSchemas'] = [SeoService::blogSchema($blog)];
    }

    return view('frontend.pages.blog.blog-details', $data);
  }
}
