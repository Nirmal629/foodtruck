@extends('frontend.layouts.category')
@section('title', @$title ?? 'All Categories')
@section('meta_title', $meta_title ?? ('All Categories | ' . siteName()))
@section('meta_description', $meta_description ?? ('Explore all food categories, street specials, and signature dishes at ' . siteName() . '.'))
@section('meta_keywords', $meta_keywords ?? ('categories, menu categories, street food, dishes, ' . siteName()))
@section('category-content')
  @include('frontend.includes.category_slider', [
      'categories' => $popularCategories,
      'categoryHeadlineBanner' => $categoryHeadlineBanner,
  ])
@endsection
