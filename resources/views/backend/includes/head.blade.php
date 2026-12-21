<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <title>{{ !empty($pageTitle) ? ($pageTitle . ' | ' . siteName()) : siteName() }}</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <!-- Theme Config Js -->
  <script src={{ asset('/public/backend/assetss/js/theme-config.js') }}></script>

  <!-- App css -->
  <link href={{ asset('/public/backend/assetss/app-saas.min.css?v=' . time()) }} rel="stylesheet" type="text/css"
    id="app-style" />
  <link href={{ asset('/public/backend/assetss/dart-scss/style.css?v=' . time()) }} rel="stylesheet" type="text/css" />

  <!-- Icons css -->
  <link href={{ asset('/public/backend/assetss/icons.min.css') }} rel="stylesheet" type="text/css" />

  <!-- Executive Admin Theme -->
  <link href="{{ asset('/public/backend/assetss/css/admin-theme.css') }}?v={{ filemtime(public_path('backend/assetss/css/admin-theme.css')) }}" rel="stylesheet" type="text/css" />

  {{-- Favicon --}}
  @php
    $backendFaviconIcoVer = file_exists(public_path('favicon.ico')) ? filemtime(public_path('favicon.ico')) : time();
    $backendFaviconPngVer = file_exists(public_path('backend/assetss/images/favicon/favicon-48x48.png')) ? filemtime(public_path('backend/assetss/images/favicon/favicon-48x48.png')) : $backendFaviconIcoVer;
  @endphp
  <link rel="icon" href="{{ asset('public/favicon.ico') }}?v={{ $backendFaviconIcoVer }}" sizes="48x48" type="image/x-icon">
  <link rel="shortcut icon" href="{{ asset('public/favicon.ico') }}?v={{ $backendFaviconIcoVer }}" type="image/x-icon">
  <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('/public/backend/assetss/images/favicon/favicon-16x16.png') }}?v={{ $backendFaviconPngVer }}">
  <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('/public/backend/assetss/images/favicon/favicon-32x32.png') }}?v={{ $backendFaviconPngVer }}">
  <link rel="icon" type="image/png" sizes="48x48" href="{{ asset('/public/backend/assetss/images/favicon/favicon-48x48.png') }}?v={{ $backendFaviconPngVer }}">
  <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('/public/backend/assetss/images/favicon/apple-touch-icon.png') }}?v={{ $backendFaviconPngVer }}">
