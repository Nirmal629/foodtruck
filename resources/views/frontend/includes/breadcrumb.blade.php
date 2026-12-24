<section class="breadcrumb-wrapper py-4 border-top">
  <div class="container-xxl">
    <nav aria-label="Breadcrumb">
      <ul class="breadcrumbs">
        <li class="breadcrumb-home">
          <a href="{{ url('/') }}">
            <span class="material-symbols-outlined breadcrumb-home-icon" aria-hidden="true">home</span>
            <span>Home</span>
          </a>
        </li>

        @if (!empty($parentCategories) && $parentCategories->isNotEmpty())
          @foreach ($parentCategories->reverse() as $parent)
            <li>
              <a href="{{ route('category.slug', $parent->slug) }}">{{ $parent->title }}</a>
            </li>
          @endforeach
        @endif

        @if (!empty($category))
          <li>
            <a href="{{ route('category.slug', $category->slug) }}">{{ $category->title }}</a>
          </li>
        @endif

        @if (!empty($productVariant))
          <li class="breadcrumb-current" aria-current="page">{{ $productVariant->product->name ?? $productVariant->name }}</li>
        @endif
      </ul>
    </nav>
  </div>
</section>
