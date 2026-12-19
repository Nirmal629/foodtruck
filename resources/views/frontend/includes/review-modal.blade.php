  <!-- Review Modal -->
  <div class="modal genericmodal fade" id="WriteReviewModal" tabindex="-1" aria-labelledby="WriteReviewModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
      <div class="modal-content">
        <div class="modal-header review-modal-header">
          <div>
            <h5 class="modal-title font20 fw-bold mb-0">Write Review</h5>
            <small class="text-muted">Rate the dish and share your feedback</small>
          </div>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form id="reviewForm" class="allForm d-flex flex-column overflow-hidden flex-grow-1" enctype="multipart/form-data">
          @csrf
          <div class="modal-body">
            <input type="hidden" name="product_variant_id" id="modal_variant_id">
            <input type="hidden" name="rating" id="ratingValue"> <!-- Rating input -->

            <div class="product_details edit review-modal-dish-card">
              <figure class="mb-0">
                <img id="modal_variant_image" src="" alt="Dish Image">
              </figure>
              <div class="details flow-rootX">
                <span class="review-dish-eyebrow">Dish Ordered</span>
                <h3 id="modal_variant_name" class="font17 fw-bold c--blackc mb-1"></h3>
                <div class="d-flex align-items-center flex-wrap gap-2 mt-1">
                  <div class="stars review-modal-stars d-flex align-items-center gap-1">
                    <ion-icon class="star" id="star1" name="star-outline" data-value="1"
                      style="cursor:pointer;"></ion-icon>
                    <ion-icon class="star" id="star2" name="star-outline" data-value="2"
                      style="cursor:pointer;"></ion-icon>
                    <ion-icon class="star" id="star3" name="star-outline" data-value="3"
                      style="cursor:pointer;"></ion-icon>
                    <ion-icon class="star" id="star4" name="star-outline" data-value="4"
                      style="cursor:pointer;"></ion-icon>
                    <ion-icon class="star" id="star5" name="star-outline" data-value="5"
                      style="cursor:pointer;"></ion-icon>
                  </div>
                  <div id="ratingText" class="font12 fw-semibold text-muted"></div>
                </div>
              </div>
            </div>

            <div class="form-element form-textarea  mt-3">
              <label for="productreview" class="form-label font13 fw-semibold text-dark mb-2">Your Review</label>
              <textarea id="productreview" name="productreview" class="form-field form-control" rows="4"
                placeholder="Tell us what you loved about the taste, portion, and packaging..."></textarea>
            </div>

            <div class="form-check review-consent-box">
              <input class="form-check-input" type="checkbox" name="consent" id="submitting" checked>
              <div id="submitting-error-container" class="text-danger font12"></div>
              <label class="form-check-label font13 text-dark" for="submitting">
                I agree to publish this review on {{ function_exists('siteName') ? siteName() : 'TingTong Thela' }}.
              </label>
            </div>
          </div>

          <div class="modal-footer review-modal-actions d-flex align-items-center gap-2">
            <button type="button" class="btn modal-cancel-btn w-50" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn modal-submit-btn w-50">Submit Review</button>
          </div>
        </form>
      </div>
    </div>
  </div>
