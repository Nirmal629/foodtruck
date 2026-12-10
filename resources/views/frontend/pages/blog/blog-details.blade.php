@extends('frontend.layouts.app')
@section('title', @$title ?: ($blog->title ?? 'Blog Details'))

@push('styles')
  <link
    href="{{ asset('public/frontend/assets/dart-scss/blog-page.css') }}?ver={{ filemtime(public_path('frontend/assets/dart-scss/blog-page.css')) }}"
    rel="stylesheet">
@endpush

@section('content')
  @php
    $authorName = !empty($blog->created_by) ? userNameById('admin', $blog->created_by) : 'Ting Tong Team';
    $blogImage = !empty($blog->image)
      ? asset('public/uploads/blogs/' . $blog->image)
      : asset('public/frontend/assets/img/default_thumb.jpg');
  @endphp

  <main class="blog-theme-page">
    <div class="container-xxl">
      <div class="blog-detail-shell">
        <a href="{{ route('blogs') }}" class="blog-back-link">
          <span class="material-symbols-outlined">arrow_back</span>
          Back to All Blogs
        </a>

        <article class="blog-detail-card">
          <div class="blog-detail-meta">
            <span class="blog-detail-chip">
              <span class="material-symbols-outlined">person</span>
              {{ $authorName }}
            </span>
            <span class="blog-detail-chip">
              <span class="material-symbols-outlined">calendar_today</span>
              {{ \Carbon\Carbon::parse($blog->created_at)->format('d M, Y') }}
            </span>
          </div>

          <h1 class="blog-detail-title">{{ $blog->title ?? '' }}</h1>

          <figure class="blog-detail-figure">
            <img
              src="{{ $blogImage }}"
              alt="{{ $blog->title ?? 'Blog image' }}"
              title="{{ $blog->title ?? '' }}"
              decoding="async"
            />
          </figure>

          @if (!empty($blog->short_description))
            <div class="blog-detail-lead">{!! $blog->short_description !!}</div>
          @endif

          <div class="blog-detail-content">{!! $blog->long_description ?? '' !!}</div>
        </article>
      </div>
    </div>
  </main>
@endsection
