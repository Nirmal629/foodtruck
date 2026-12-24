




<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
@php
  $seo = \App\Services\Frontend\SeoService::buildMeta([
      'title' => trim($__env->yieldContent('title', $title ?? '')),
      'meta_title' => trim($__env->yieldContent('meta_title', $meta_title ?? '')),
      'meta_description' => trim($__env->yieldContent('meta_description', $meta_description ?? ($meta_desc ?? ''))),
      'meta_keywords' => trim($__env->yieldContent('meta_keywords', $meta_keywords ?? '')),
      'og_type' => $og_type ?? 'website',
      'og_image' => $og_image ?? null,
      'robots' => $meta_robots ?? null,
  ]);
  $faviconIcoVer = file_exists(public_path('favicon.ico')) ? filemtime(public_path('favicon.ico')) : time();
  $faviconPngVer = file_exists(public_path('frontend/assets/img/favicon/favicon-48x48.png')) ? filemtime(public_path('frontend/assets/img/favicon/favicon-48x48.png')) : $faviconIcoVer;
  $jsonLdSchemas = array_merge(
      [
          \App\Services\Frontend\SeoService::websiteSchema(),
          \App\Services\Frontend\SeoService::organizationSchema(),
      ],
      is_array($seoSchemas ?? null) ? $seoSchemas : []
  );
@endphp
<meta name="theme-color" content="#ec6100">
<meta name="robots" content="{{ $seo['robots'] }}">
<link rel="canonical" href="{{ $seo['canonical'] }}">
<meta name="keywords" content="{{ $seo['keywords'] }}">
<meta name="description" content="{{ $seo['description'] }}">
<meta property="og:site_name" content="{{ $seo['brand'] }}">
<meta property="og:locale" content="en_IN">
<meta property="og:title" content="{{ $seo['title'] }}">
<meta property="og:description" content="{{ $seo['description'] }}">
<meta property="og:type" content="{{ $seo['og_type'] }}">
<meta property="og:url" content="{{ $seo['canonical'] }}">
<meta property="og:image" content="{{ $seo['og_image'] }}">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $seo['title'] }}">
<meta name="twitter:description" content="{{ $seo['description'] }}">
<meta name="twitter:image" content="{{ $seo['og_image'] }}">
@foreach ($jsonLdSchemas as $schema)
  <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endforeach

<link rel="icon" href="{{ asset('public/favicon.ico') }}?v={{ $faviconIcoVer }}" sizes="48x48" type="image/x-icon">
<link rel="shortcut icon" href="{{ asset('public/favicon.ico') }}?v={{ $faviconIcoVer }}" type="image/x-icon">
<link rel="icon" type="image/png" sizes="16x16" href="{{ asset('public/frontend/assets/img/favicon/favicon-16x16.png') }}?v={{ $faviconPngVer }}">
<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('public/frontend/assets/img/favicon/favicon-32x32.png') }}?v={{ $faviconPngVer }}">
<link rel="icon" type="image/png" sizes="48x48" href="{{ asset('public/frontend/assets/img/favicon/favicon-48x48.png') }}?v={{ $faviconPngVer }}">
<link rel="icon" type="image/png" sizes="192x192" href="{{ asset('public/frontend/assets/img/favicon/android-chrome-192x192.png') }}?v={{ $faviconPngVer }}">
<link rel="apple-touch-icon" sizes="180x180" href="{{ asset('public/frontend/assets/img/favicon/apple-touch-icon.png') }}?v={{ $faviconPngVer }}">
<link rel="manifest" href="{{ asset('public/site.webmanifest') }}?v={{ $faviconPngVer }}">
<!-- Libraries Stylesheet -->
<link href="{{ asset('public/frontend/assets/lib/swiper@9/swiper-bundle.min.css') }}" rel="stylesheet">

<!-- Google Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Rubik:ital,wght@0,300..900;1,300..900&display=swap"
  rel="stylesheet">

<!-- Material Icons -->
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@48,400,0,0"
  rel="stylesheet">
<link href="{{ asset('/public/backend/assetss/icons.min.css') }}" rel="stylesheet" type="text/css" />
<!-- Bootstrap Css -->
<link href="{{ asset('public/frontend/assets/lib/bootstrap.css') }}" rel="stylesheet">

<!-- Template Stylesheet -->
<link
  href="{{ asset('public/frontend/assets/dart-scss/style.css') }}?ver={{ filemtime(public_path('frontend/assets/dart-scss/style.css')) }}"
  rel="stylesheet">
<link
  href="{{ asset('public/frontend/assets/dart-scss/custom-footer.css') }}?ver={{ filemtime(public_path('frontend/assets/dart-scss/custom-footer.css')) }}"
  rel="stylesheet">

<link rel="stylesheet" href="{{ asset('/public/backend/assetss/intlTelInput/intlTelInput.min.css') }}">
<style>
  .iti {
    width: 100%;
  }

  .iti input {
    width: 100%;
    padding: 10px;
  }
</style>
