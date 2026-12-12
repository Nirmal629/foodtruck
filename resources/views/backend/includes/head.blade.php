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
    $backendFaviconUrl = (function_exists('siteLogo') && siteLogo()) ? siteLogo() : asset('/public/backend/assetss/images/favicon/favicon-32x32.png');
  @endphp
  <link rel="icon" href="{{ $backendFaviconUrl }}">
  <link rel="shortcut icon" href="{{ $backendFaviconUrl }}">
