<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <title><?php echo e(!empty($pageTitle) ? ($pageTitle . ' | ' . siteName()) : siteName()); ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

  <!-- Theme Config Js -->
  <script src=<?php echo e(asset('/public/backend/assetss/js/theme-config.js')); ?>></script>

  <!-- App css -->
  <link href=<?php echo e(asset('/public/backend/assetss/app-saas.min.css?v=' . time())); ?> rel="stylesheet" type="text/css"
    id="app-style" />
  <link href=<?php echo e(asset('/public/backend/assetss/dart-scss/style.css?v=' . time())); ?> rel="stylesheet" type="text/css" />

  <!-- Icons css -->
  <link href=<?php echo e(asset('/public/backend/assetss/icons.min.css')); ?> rel="stylesheet" type="text/css" />

  <!-- Executive Admin Theme -->
  <link href="<?php echo e(asset('/public/backend/assetss/css/admin-theme.css')); ?>?v=<?php echo e(filemtime(public_path('backend/assetss/css/admin-theme.css'))); ?>" rel="stylesheet" type="text/css" />

  
  <?php
    $backendFaviconUrl = (function_exists('siteLogo') && siteLogo()) ? siteLogo() : asset('/public/backend/assetss/images/favicon/favicon-32x32.png');
  ?>
  <link rel="icon" href="<?php echo e($backendFaviconUrl); ?>">
  <link rel="shortcut icon" href="<?php echo e($backendFaviconUrl); ?>">
<?php /**PATH C:\xampp\htdocs\foodtruck\resources\views/backend/includes/head.blade.php ENDPATH**/ ?>