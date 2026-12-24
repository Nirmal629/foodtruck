@forelse ($moreReviews as $value)
  @php
    $reviewerName = $value->user
      ? trim("{$value->user->first_name} {$value->user->middle_name} {$value->user->last_name}")
      : 'Verified Customer';
    $userImgData = $value->user_id ? userImageById('', $value->user_id) : null;
    $reviewerAvatar = !empty($userImgData['image'])
      ? $userImgData['image']
      : asset('public/frontend/assets/img/home/top_user_thumb.jpg');
    $rating = max(0, min(5, (int) round((float) ($value->rating ?? 0))));
  @endphp
  <div class="review-items mt-3 p-3 bg-white border" style="border-radius: 5px; border-color: rgba(236, 97, 0, 0.14) !important;">
    <img src="{{ $reviewerAvatar }}" class="review-user" alt="{{ $reviewerName }}" style="border-radius: 5px;" />

    <div class="review-content-info flow-rootX">
      <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-1">
        <div class="review-star d-inline-flex align-items-center gap-1 mb-0">
          @for ($i = 1; $i <= 5; $i++)
            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" class="bi bi-star-fill" viewBox="0 0 16 16"
              fill="{{ $i <= $rating ? '#F69029' : '#E0E0E0' }}">
              <path
                d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z">
              </path>
            </svg>
          @endfor
          <span class="ms-1 fw-bold" style="font-size: 12.5px; color: #23140d;">{{ $rating }}.0</span>
        </div>

        @if (auth()->check() && (int) $value->user_id === (int) auth()->id())
          <span class="badge" style="background: #fff5e6; color: #c2410c; border: 1px solid rgba(236, 97, 0, 0.25); border-radius: 5px; font-size: 11px;">Your Review</span>
        @endif
      </div>

      @if (!empty($value->productreview))
        <p class="mb-2" style="font-size: 13.75px; line-height: 1.6; color: #4b3123;">
          {{ $value->productreview }}
        </p>
      @endif

      @if ($value->reviewImages && $value->reviewImages->isNotEmpty())
        <div class="review-gallery mt-2 d-flex flex-wrap gap-2">
          @foreach ($value->reviewImages as $img)
            @php
              $imageUrl = is_array($img) ? $img['image'] : asset('public/reviews/' . $img->image);
            @endphp
            <a href="{{ $imageUrl }}" data-lightbox="review-{{ $value->id }}" data-title="Review Image">
              <img src="{{ $imageUrl }}" alt="Review Image" class="img-thumbnail"
                style="width: 72px; height: 72px; object-fit: cover; border-radius: 5px;" />
            </a>
          @endforeach
        </div>
      @endif

      <div class="review-user-details d-flex align-items-center justify-content-between flex-wrap gap-2 mt-2" style="font-size: 12.5px;">
        <p class="fw-semibold c--blackc m-0">{{ $reviewerName }}</p>
        <p class="c--gry m-0">{{ convertDate($value->created_at) }}</p>
      </div>
    </div>
  </div>
@empty
  <div class="text-center py-4 px-3 border bg-light" style="border-radius: 5px; border-color: rgba(236, 97, 0, 0.14) !important;">
    <p class="mb-0 fw-semibold text-muted" style="font-size: 13.5px;">No reviews yet. Be the first to rate this dish!</p>
  </div>
@endforelse
