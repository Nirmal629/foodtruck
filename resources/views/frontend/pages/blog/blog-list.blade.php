@php
  $hasBlogDetailsRoute = \Illuminate\Support\Facades\Route::has('blog.details');
@endphp

<div class="row g-4">
  @forelse ($blogs as $item)
    @php
      $imgRel = !empty($item->image) ? 'public/uploads/blogs/' . $item->image : '';
      $thumbRel = !empty($item->image) ? 'public/uploads/blogs/thumbnail/' . $item->image : '';
      if ($thumbRel && file_exists(public_path('uploads/blogs/thumbnail/' . $item->image))) {
        $blogImgUrl = asset($thumbRel);
      } elseif ($imgRel) {
        $blogImgUrl = asset($imgRel);
      } else {
        $blogImgUrl = asset('public/frontend/assets/img/default_thumb.jpg');
      }

      $plainDesc = trim(strip_tags((string) ($item->short_description ?? '')));
      $excerpt = mb_strlen($plainDesc) > 125
        ? mb_substr($plainDesc, 0, 125) . '...'
        : $plainDesc;

      $detailsUrl = $hasBlogDetailsRoute ? route('blog.details', $item->slug) : 'javascript:void(0);';
      $authorName = $item->created_by ? userNameById('admin', $item->created_by) : 'Ting Tong Team';
    @endphp

    <div class="col-lg-4 col-md-6">
      <article class="blog-post-card">
        <figure class="blog-post-media">
          <img
            src="{{ $blogImgUrl }}"
            alt="{{ $item->title }}"
            title="{{ $item->title }}"
            loading="lazy"
            decoding="async"
          />
          <span class="blog-post-date-badge">
            <span class="material-symbols-outlined">calendar_today</span>
            {{ formatDate($item->created_at, 'd M, Y') }}
          </span>
        </figure>

        <div class="blog-post-body">
          <div class="blog-post-author">
            <span class="material-symbols-outlined">person</span>
            {{ $authorName }}
          </div>

          <h2 class="blog-post-title">{{ $item->title }}</h2>

          @if ($excerpt !== '')
            <p class="blog-post-excerpt">{{ $excerpt }}</p>
          @endif

          <div class="blog-post-footer">
            <a href="{{ $detailsUrl }}" class="blog-read-btn">
              Read More
              <span class="material-symbols-outlined">arrow_forward</span>
            </a>
          </div>
        </div>
      </article>
    </div>
  @empty
    <div class="col-12">
      <div class="blog-empty-card">
        <div class="blog-empty-icon">
          <span class="material-symbols-outlined">newspaper</span>
        </div>
        <h3 class="blog-empty-title">No Blogs Found</h3>
        <p class="blog-empty-text">
          @if (request('search') || request('from_date') || request('to_date'))
            No stories match your current search or date filters. Reset your filters to browse all articles.
          @else
            Fresh kitchen stories, street food specials, and updates are cooking right now. Check back soon!
          @endif
        </p>
        @if (request('search') || request('from_date') || request('to_date'))
          <button type="button" class="blog-read-btn border-0" onclick="resetFilters()">
            <span class="material-symbols-outlined">refresh</span>
            Clear Filters
          </button>
        @else
          <a href="{{ route('category.list') }}" class="blog-read-btn">
            Explore Our Menu
            <span class="material-symbols-outlined">arrow_forward</span>
          </a>
        @endif
      </div>
    </div>
  @endforelse
</div>

@if (method_exists($blogs, 'hasPages') && $blogs->hasPages())
  <div class="blog-pagination-wrap">
    {{ $blogs->appends(request()->query())->links() }}
  </div>
@endif
