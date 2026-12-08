@extends('backend.layouts.app')
@section('page-styles')
  <link href="{{ asset('/public/backend/assetss/select2/select2.min.css') }}" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@25.3.0/build/css/intlTelInput.css">
@endsection

@section('content')
  <x-breadcrumb :pageTitle="$pageTitle" :skipLevels=[0] />
  <div class="row site-settings-page">
    <div class="col-xl-12 col-lg-12">
      <div class="card settings-shell-card">
        <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
          <ul class="nav nav-pills settings-nav-pills mb-0" role="tablist">
            <li class="nav-item" role="presentation">
              <a href="#general" data-bs-toggle="tab" aria-expanded="true" class="nav-link active" role="tab">
                <i class="ri-store-2-line"></i>
                <span>General</span>
              </a>
            </li>
            <li class="nav-item" role="presentation">
              <a href="#mail_config" data-bs-toggle="tab" aria-expanded="false" class="nav-link" id="mail_config-tab"
                role="tab">
                <i class="ri-mail-settings-line"></i>
                <span>Email</span>
              </a>
            </li>
          </ul>
        </div>
        <div class="card-body p-0">
          <div class="tab-content">
            <div class="tab-pane show active" id="general">
              <div class="settings-section-block">
                <h2 class="settings-section-heading">Store Brand &amp; Logo</h2>
                <form id="siteSettingsForm">
                  @csrf
                  <div class="d-flex flex-wrap align-items-start gap-3 required">
                    <label class="form-label mb-0 pt-1 fw-semibold">Store Logo</label>
                    <div class="settings-logo-uploader">
                      @include('components.image-uploader', [
                          'imageLink' => siteLogo(),
                          'route' => route('admin.upload-site-logo'),
                          'resolution' => [null, null],
                          'preserve_original' => true,
                          'max_size' => 2048,
                      ])
                    </div>
                  </div>
                </form>
              </div>

              <form id="siteGeneralForm">
                @csrf
                <div class="settings-section-block">
                  <h2 class="settings-section-heading">Store Settings</h2>
                  <div class="row g-3">
                    <div class="col-xl-4 col-md-6">
                      <div class="required">
                        <label for="sitename" class="form-label">Store Name</label>
                        <input type="text" class="form-control only-alphabet-symbols" name="sitename" id="sitename"
                          placeholder="Enter Store Name" value="{{ $settings['sitename'] ?? '' }}">
                      </div>
                    </div>
                    <div class="col-xl-4 col-md-6">
                      <div class="required">
                        <label for="siteurl" class="form-label">Store URL</label>
                        <input type="text" class="form-control" id="siteurl" name="siteurl"
                          placeholder="Enter Store URL" value="{{ $settings['siteurl'] ?? '' }}">
                        <div class="siteurl-error-container"></div>
                      </div>
                    </div>
                    <div class="col-xl-4 col-md-6">
                      <div class="required">
                        <label for="site_email" class="form-label">Email Address</label>
                        <input type="email" class="form-control" name="site_email" id="site_email"
                          placeholder="Enter email" value="{{ $settings['site_email'] ?? '' }}">
                        <div class="site_email-error-container"></div>
                      </div>
                    </div>
                    <div class="col-xl-4 col-md-6">
                      <div class="required">
                        <label for="site_primary_phone" class="form-label">Phone</label>
                        <input type="text" class="form-control only-numbers" name="site_primary_phone"
                          id="site_primary_phone" placeholder="Enter Phone Number"
                          value="{{ $settings['site_primary_phone'] ?? '' }}" inputmode="numeric">
                        <div class="site_primary_phone-error-container"></div>
                      </div>
                    </div>
                    <div class="col-xl-4 col-md-6">
                      <div class="not-required">
                        <label for="site_secondary_phone" class="form-label">Alternate Phone</label>
                        <input type="text" class="form-control only-numbers" name="site_secondary_phone"
                          id="site_secondary_phone" placeholder="Enter Phone Number"
                          value="{{ $settings['site_secondary_phone'] ?? '' }}" inputmode="numeric">
                        <div class="site_secondary_phone-error-container"></div>
                      </div>
                    </div>
                    <div class="col-xl-4 col-md-6">
                      <div class="not-required">
                        <label for="tax_no" class="form-label">{{ config('defaults.tax_name') }} No</label>
                        <input type="text" class="form-control" name="tax_no" id="tax_no"
                          placeholder="Enter {{ config('defaults.tax_name') }} No"
                          value="{{ $settings['tax_no'] ?? '' }}">
                        <div class="tax_no-error-container"></div>
                      </div>
                    </div>
                    <div class="col-xl-4 col-md-6">
                      <div class="not-required">
                        <label for="currency" class="form-label">Default Currency</label>
                        <select class="form-select select2" name="currency" id="currency">
                          @foreach ($currencies as $currency)
                            <option value="{{ Hashids::encode($currency['id']) }}"
                              {{ $currency['id'] == ($settings['currency_id'] ?? 0) ? 'selected' : '' }}>
                              {{ $currency['name'] }}
                            </option>
                          @endforeach
                        </select>
                        <div class="tax_no-error-container"></div>
                      </div>
                    </div>
                    <div class="col-xl-4 col-md-6">
                      <div class="not-required">
                        <label for="order_copy_to" class="form-label">Order Mails Copy To</label>
                        <select class="form-select select2" name="order_copy_to" id="order_copy_to">
                          @foreach ($roles as $role)
                            <option value="{{ Hashids::encode($role['id']) }}"
                              {{ $role['id'] == ($settings['order_copy_to'] ?? 0) ? 'selected' : '' }}>
                              {{ $role['name'] }}
                            </option>
                          @endforeach
                        </select>
                        <div class="tax_no-error-container"></div>
                      </div>
                    </div>
                    <div class="col-xl-4 col-md-6">
                      <div class="not-required">
                        <label for="threshold_mails" class="form-label">Threshold Mails To</label>
                        <select class="form-select select2" name="threshold_mails" id="threshold_mails">
                          @foreach ($roles as $role)
                            <option value="{{ Hashids::encode($role['id']) }}"
                              {{ $role['id'] == ($settings['threshold_mails'] ?? 0) ? 'selected' : '' }}>
                              {{ $role['name'] }}
                            </option>
                          @endforeach
                        </select>
                        <div class="tax_no-error-container"></div>
                      </div>
                    </div>
                    <div class="col-xl-4 col-md-6">
                      <div class="not-required">
                        <label for="two_factor_auth" class="form-label">Two Factor Authentication</label>
                        <select class="form-select select2" name="two_factor_auth" id="two_factor_auth">
                          <option value="1"
                            {{ isset($settings['payment_gateway']) && $settings['two_factor_auth'] == 1 ? 'selected' : '' }}>
                            Yes</option>
                          <option value="2"
                            {{ isset($settings['payment_gateway']) && $settings['two_factor_auth'] == 2 ? 'selected' : '' }}>
                            No</option>
                        </select>
                        <div class="tax_no-error-container"></div>
                      </div>
                    </div>
                    <div class="col-xl-4 col-md-6">
                      <div class="not-required">
                        <label for="payment_gateway" class="form-label">Payment Gateway</label>
                        <select class="form-select select2" name="payment_gateway" id="payment_gateway">
                          <option value="1"
                            {{ isset($settings['payment_gateway']) && $settings['payment_gateway'] == 1 ? 'selected' : '' }}>
                            Stripe</option>
                          <option value="2"
                            {{ isset($settings['payment_gateway']) && $settings['payment_gateway'] == 2 ? 'selected' : '' }}>
                            Paypal</option>
                        </select>
                        <div class="tax_no-error-container"></div>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="settings-section-block">
                  <h2 class="settings-section-heading">Store Address</h2>
                  <div class="row g-3">
                    <div class="col-xl-4 col-md-6">
                      <div class="not-required">
                        <label for="address1" class="form-label">Address Line 1</label>
                        <input type="text" class="form-control" name="address1" id="address1"
                          placeholder="Enter Address Line 1" value="{{ $settings['address1'] ?? '' }}">
                        <div class="address1-error-container"></div>
                      </div>
                    </div>
                    <div class="col-xl-4 col-md-6">
                      <div class="not-required">
                        <label for="address2" class="form-label">Address Line 2</label>
                        <input type="text" class="form-control" name="address2" id="address2"
                          placeholder="Enter Address Line 2" value="{{ $settings['address2'] ?? '' }}">
                        <div class="address2-error-container"></div>
                      </div>
                    </div>
                    <div class="col-xl-4 col-md-6">
                      <div class="not-required">
                        <label for="landmark" class="form-label">Landmark</label>
                        <input type="text" class="form-control" name="landmark" id="landmark"
                          placeholder="Enter Landmark" value="{{ $settings['landmark'] ?? '' }}">
                        <div class="landmark-error-container"></div>
                      </div>
                    </div>
                    @if (!config('defaults.country_id'))
                      <div class="col-xl-4 col-md-6">
                        <div class="not-required">
                          <label for="country" class="form-label">Country</label>
                          <select class="form-select select2" name="country" id="country">
                            @foreach ($countries as $country)
                              <option value="{{ Hashids::encode($country['id']) }}"
                                {{ $settings['country_id'] == $country['id'] ? 'selected' : '' }}>
                                {{ $country['name'] }}
                              </option>
                            @endforeach
                          </select>
                          <div class="country-error-container"></div>
                        </div>
                      </div>
                    @else
                      <input type="hidden" name="country" value="{{ Hashids::encode(config('defaults.country_id')) }}">
                    @endif
                    <div class="col-xl-4 col-md-6">
                      <div class="not-required">
                        <label for="state" class="form-label">State</label>
                        <select class="form-select select2" name="state" id="state">
                          <option value=""></option>
                          @foreach ($stateList as $state)
                            <option value="{{ Hashids::encode($state['id']) }}"
                              {{ $state['id'] == ($settings['state_id'] ?? 0) ? 'selected' : '' }}>
                              {{ $state['name'] }}
                            </option>
                          @endforeach
                        </select>
                        <div class="state-error"></div>
                      </div>
                    </div>
                    <div class="col-xl-4 col-md-6">
                      <div class="not-required">
                        <label for="city" class="form-label">City</label>
                        <input type="text" class="form-control" name="city" id="city"
                          placeholder="Enter City" value="{{ $settings['city'] ?? '' }}">
                        <div class="city-error-container"></div>
                      </div>
                    </div>
                    <div class="col-xl-4 col-md-6">
                      <div class="not-required">
                        <label for="zip_code" class="form-label">Zip Code</label>
                        <input type="text" class="form-control only-zip-code" name="zip_code" id="zip_code"
                          placeholder="Enter Zip Code" value="{{ $settings['zip_code'] ?? '' }}">
                        <div class="zip_code-error-container"></div>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="settings-section-block">
                  <h2 class="settings-section-heading">Social Media Links</h2>
                  <div class="row g-3">
                    <div class="col-xl-4 col-md-6">
                      <div class="not-required">
                        <label for="facebook_link" class="form-label">Facebook Link</label>
                        <input type="text" class="form-control" name="facebook_link" id="facebook_link"
                          placeholder="Enter Facebook Link" value="{{ $settings['facebook_link'] ?? '' }}">
                        <div class="facebook_link-error-container"></div>
                      </div>
                    </div>
                    <div class="col-xl-4 col-md-6">
                      <div class="not-required">
                        <label for="x_link" class="form-label">X (Twitter) Link</label>
                        <input type="text" class="form-control" name="x_link" id="x_link"
                          placeholder="Enter X (Twitter) Link" value="{{ $settings['x_link'] ?? '' }}">
                        <div class="x_link-error-container"></div>
                      </div>
                    </div>
                    <div class="col-xl-4 col-md-6">
                      <div class="not-required">
                        <label for="instagram_link" class="form-label">Instagram link</label>
                        <input type="text" class="form-control" name="instagram_link" id="instagram_link"
                          placeholder="Enter Instagram link" value="{{ $settings['instagram_link'] ?? '' }}">
                        <div class="instagram_link-error-container"></div>
                      </div>
                    </div>
                    <div class="col-xl-4 col-md-6">
                      <div class="not-required">
                        <label for="youtube_link" class="form-label">Youtube Link</label>
                        <input type="text" class="form-control" name="youtube_link" id="youtube_link"
                          placeholder="Enter Youtube Link" value="{{ $settings['youtube_link'] ?? '' }}">
                        <div class="youtube_link-error-container"></div>
                      </div>
                    </div>
                    <div class="col-xl-4 col-md-6">
                      <div class="not-required">
                        <label for="linkedin_link" class="form-label">LinkedIn Link</label>
                        <input type="text" class="form-control" name="linkedin_link" id="linkedin_link"
                          placeholder="Enter LinkedIn Link" value="{{ $settings['linkedin_link'] ?? '' }}">
                        <div class="linkedin_link-error-container"></div>
                      </div>
                    </div>
                    <div class="col-xl-4 col-md-6">
                      <div class="not-required">
                        <label for="google_map" class="form-label">Google Map Link</label>
                        <input type="text" class="form-control" name="google_map" id="google_map"
                          placeholder="Enter Google Map Embed Code " value="{{ $settings['google_map'] ?? '' }}">
                        <div class="google_map-error-container"></div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="not-required">
                        <label for="google_play_link" class="form-label">Google Playstore Link</label>
                        <input type="text" class="form-control" name="google_play_link" id="google_play_link"
                          placeholder="Enter Google Playstore Link"
                          value="{{ $settings['google_play_link'] ?? '' }}">
                        <div class="google_play_link-error-container"></div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="not-required">
                        <label for="apple_app_link" class="form-label">Apple Appstore Link</label>
                        <input type="text" class="form-control" name="apple_app_link" id="apple_app_link"
                          placeholder="Enter Apple Appstore Link" value="{{ $settings['apple_app_link'] ?? '' }}">
                        <div class="apple_app_link-error-container"></div>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="settings-action-bar">
                  <button type="submit" class="btn btn-primary px-4">Submit</button>
                </div>
              </form>
            </div>

            <div class="tab-pane" id="mail_config">
              <form id="mailConfigForm">
                @csrf
                <div class="settings-section-block">
                  <h2 class="settings-section-heading">Email Configuration</h2>

                  <div class="settings-info-banner" role="note">
                    <i class="ri-shield-check-line font-16"></i>
                    <span>Mail fields are locked in read-only mode to prevent accidental configuration errors. Click <strong>Edit</strong> to modify.</span>
                  </div>

                  <div class="row g-3">
                    <div class="col-xl-3 col-md-6">
                      <div class="required">
                        <label for="mail_mailer" class="form-label">Driver</label>
                        <input type="text" class="form-control" name="mail_mailer" id="mail_mailer"
                          placeholder="Enter Driver" value="{{ $mail['mail_mailer'] ?? env('MAIL_MAILER') }}"
                          readonly>
                        <div class="mail_driver-error-container"></div>
                      </div>
                    </div>
                    <div class="col-xl-3 col-md-6">
                      <div class="required">
                        <label for="mail_host" class="form-label">Host</label>
                        <input type="text" class="form-control" name="mail_host" id="mail_host"
                          placeholder="Enter Host" value="{{ $mail['mail_host'] ?? env('MAIL_HOST') }}" readonly>
                        <div class="mail_host-error-container"></div>
                      </div>
                    </div>
                    <div class="col-xl-3 col-md-6">
                      <div class="required">
                        <label for="mail_port" class="form-label">Port</label>
                        <input type="text" class="form-control only-numbers" name="mail_port" id="mail_port"
                          placeholder="Enter Port" value="{{ $mail['mail_port'] ?? env('MAIL_PORT') }}" readonly>
                        <div class="mail_port-error-container"></div>
                      </div>
                    </div>
                    <div class="col-xl-3 col-md-6">
                      <div class="required">
                        <label for="mail_username" class="form-label">Username</label>
                        <input type="text" class="form-control" name="mail_username" id="mail_username"
                          placeholder="Enter Username" value="{{ $mail['mail_username'] ?? env('MAIL_USERNAME') }}"
                          readonly>
                        <div class="mail_username-error-container"></div>
                      </div>
                    </div>
                    <div class="col-xl-3 col-md-6">
                      <div class="required">
                        <label for="mail_password" class="form-label">Password</label>
                        <input type="password" class="form-control" name="mail_password" id="mail_password"
                          placeholder="Enter Password" value="{{ $mail['mail_password'] ?? env('MAIL_PASSWORD') }}"
                          readonly>
                        <div class="mail_password-error-container"></div>
                      </div>
                    </div>
                    <div class="col-xl-3 col-md-6">
                      <div class="required">
                        <label for="mail_encryption" class="form-label">Encryption</label>
                        <input type="text" class="form-control" name="mail_encryption" id="mail_encryption"
                          placeholder="Enter Encryption"
                          value="{{ $mail['mail_encryption'] ?? env('MAIL_ENCRYPTION') }}" readonly>
                        <div class="mail_encryption-error-container"></div>
                      </div>
                    </div>
                    <div class="col-xl-3 col-md-6">
                      <div class="required">
                        <label for="mail_from_address" class="form-label">From Address</label>
                        <input type="text" class="form-control" name="mail_from_address" id="mail_from_address"
                          placeholder="Enter From Address"
                          value="{{ $mail['mail_from_address'] ?? env('MAIL_FROM_ADDRESS') }}" readonly>
                        <div class="mail_from_address-error-container"></div>
                      </div>
                    </div>
                    <div class="col-xl-3 col-md-6">
                      <div class="required">
                        <label for="mail_from_name" class="form-label">From Name</label>
                        <input type="text" class="form-control" name="mail_from_name" id="mail_from_name"
                          placeholder="Enter From Name"
                          value="{{ $mail['mail_from_name'] ?? env('MAIL_FROM_NAME') }}" readonly>
                        <div class="mail_from_name-error-container"></div>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="settings-action-bar">
                  <div class="d-flex justify-content-end align-items-center gap-2">
                    <button type="button" class="btn btn-primary px-4" id="editMailBtn">Edit</button>
                    <button type="button" class="btn btn-secondary px-4" id="backMailBtn"
                      style="display: none">Cancel</button>
                    <button type="submit" class="btn btn-primary px-4" id="updateMailBtn"
                      style="display: none">Submit</button>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
@section('page-scripts')
  <script src="{{ asset('/public/backend/assetss/js/jquery.validate.min.js') }}"></script>
  <script src="{{ asset('/public/backend/assetss/select2/select2.min.js') }}"></script>
  <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@25.3.0/build/js/intlTelInput.min.js"></script>
  <script src="{{ asset('/public/common/js/custom_input.js?v=1' . time()) }}"></script>
  <script>
    function ajaxFormSubmission(url, data, callback) {
      $.ajax({
        type: "POST",
        url: url,
        data: data,
        success: function(response) {
          if (response.success) {
            swalNotify("Success!", response.message, "success");
            callback(true);
          } else {
            swalNotify("Oops!", response.message, "error");
            callback(false);
          }
        },
        error: function(error) {
          swalNotify("Error!", error.responseJSON.message, "error");
          callback(false);
        }
      });
    }
    $('#siteGeneralForm').validate({
      rules: {
        siteurl: {
          required: true,
          url: true,
          maxlength: 100
        },
        sitename: {
          required: true,
          maxlength: 100
        },
        site_email: {
          required: true,
          email: true,
          maxlength: 100
        },
        site_primary_phone: {
          required: true,
          validPhone: true
        },
        site_secondary_phone: {
          validAlternatePhone: true
        },
        address1: {
          maxlength: 100
        },
        address2: {
          maxlength: 100
        },
        landmark: {
          maxlength: 100
        },
        city: {
          maxlength: 100
        },
        zip_code: {
          maxlength: 15
        },
        facebook_link: {
          facebook: true,
          maxlength: 100
        },
        x_link: {
          twitter: true,
          maxlength: 100
        },
        instagram_link: {
          instagram: true,
          maxlength: 100
        },
        youtube_link: {
          youtube: true,
          maxlength: 100
        },
        linkedin_link: {
          linkedin: true,
          maxlength: 100
        },
        google_map: {
          googlemap: true
        },
        google_play_link: {
          googleplay: true,
          maxlength: 200
        },
        apple_app_link: {
          appstore: true,
          maxlength: 200
        }
      },
      messages: {
        siteurl: {
          required: "{{ __('validation.required', ['attribute' => 'Store URL']) }}",
          url: "{{ __('validation.url', ['attribute' => 'Store URL']) }}",
          maxlength: "{{ __('validation.maxlength', ['attribute' => 'Store URL', 'max' => 100]) }}"
        },
        sitename: {
          required: "{{ __('validation.required', ['attribute' => 'Store Name']) }}",
          maxlength: "{{ __('validation.maxlength', ['attribute' => 'Store Name', 'max' => 100]) }}"
        },
        site_email: {
          required: "{{ __('validation.required', ['attribute' => 'Email Address']) }}",
          email: "{{ __('validation.invalid', ['attribute' => 'Email Format']) }}",
          maxlength: "{{ __('validation.maxlength', ['attribute' => 'Email Address', 'max' => 100]) }}"
        },
        site_primary_phone: {
          required: "{{ __('validation.required', ['attribute' => 'Phone']) }}",
          minlength: "{{ __('validation.minlength', ['attribute' => 'Phone', 'min' => 10]) }}",
          maxlength: "{{ __('validation.maxlength', ['attribute' => 'Phone', 'max' => 10]) }}"
        },
        site_secondary_phone: {
          minlength: "{{ __('validation.minlength', ['attribute' => 'Alternate Phone Number', 'min' => 10]) }}",
          maxlength: "{{ __('validation.maxlength', ['attribute' => 'Alternate Phone Number', 'max' => 10]) }}"
        },
        address1: {
          maxlength: "{{ __('validation.maxlength', ['attribute' => 'Address 1', 'max' => 100]) }}"
        },
        address2: {
          maxlength: "{{ __('validation.maxlength', ['attribute' => 'Address 2', 'max' => 100]) }}"
        },
        landmark: {
          maxlength: "{{ __('validation.maxlength', ['attribute' => 'Landmark', 'max' => 100]) }}"
        },
        city: {
          maxlength: "{{ __('validation.maxlength', ['attribute' => 'City', 'max' => 100]) }}"
        },
        zip_code: {
          maxlength: "{{ __('validation.maxlength', ['attribute' => 'Zip Code', 'max' => 15]) }}"
        },
        facebook_link: {
          maxlength: "{{ __('validation.maxlength', ['attribute' => 'Facebook Link', 'max' => 100]) }}"
        },
        x_link: {
          maxlength: "{{ __('validation.maxlength', ['attribute' => 'X Link', 'max' => 100]) }}"
        },
        instagram_link: {
          url: "{{ __('validation.url', ['attribute' => 'Instagram Link']) }}",
          maxlength: "{{ __('validation.maxlength', ['attribute' => 'Instagram Link', 'max' => 100]) }}"
        },
        youtube_link: {
          url: "{{ __('validation.url', ['attribute' => 'Youtube Link']) }}",
          maxlength: "{{ __('validation.maxlength', ['attribute' => 'Youtube Link', 'max' => 100]) }}"
        },
        linkedin_link: {
          url: "{{ __('validation.url', ['attribute' => 'Linkedin Link']) }}",
          maxlength: "{{ __('validation.maxlength', ['attribute' => 'Linkedin Link', 'max' => 100]) }}"
        },
        google_play_link: {
          maxlength: "{{ __('validation.maxlength', ['attribute' => 'Google Play Link', 'max' => 100]) }}"
        },
        apple_app_link: {
          maxlength: "{{ __('validation.maxlength', ['attribute' => 'App Store Link', 'max' => 100]) }}"
        }
      },
      errorElement: "div",
      errorPlacement: function(error, element) {
        let errorContainer = $(`#${element.attr('id')}-error-container`);
        if (errorContainer.length) {
          error.appendTo(errorContainer);
        } else {
          error.insertAfter(element); // Fallback
        }
      },
      highlight: function(element) {
        $(element).addClass("is-invalid").removeClass("is-valid");
      },
      unhighlight: function(element) {
        $(element).removeClass("is-invalid").addClass("is-valid");
      },
      submitHandler: function(form) {
        if ($('#site_primary_phone').val() === $('#site_secondary_phone').val()) {
          $('.site_secondary_phone-error-container').addClass('error').html(
            "{{ __('validation.cant_match', ['attribute' => 'Alternate Phone Number', 'target' => 'Phone']) }}"
          );
          return;
        }

        const data = $('#siteGeneralForm').serialize()
        ajaxFormSubmission("{{ route('admin.site_settings.store') }}", data, function(status) {
          if (status) {
            $('#siteGeneralForm .is-valid').removeClass('is-valid');
          }
        });
      }
    });


    $('#editMailBtn').on('click', function() {
      swalConfirm("Are you sure to Edit?", "Incorrect mail settings may cause issues!!!").then((result) => {
        if (result
          .isConfirmed) {
          $('#mailConfigForm input').prop('readonly', false);
          $('#mail_driver').focus();
          setUpdateEmailButtons(true);
        }
      });
    });

    setUpdateEmailButtons(false);
    $('#backMailBtn').on('click', function() {
      $('#mailConfigForm input').prop('readonly', true);
      setUpdateEmailButtons(false);
    });

    function setUpdateEmailButtons(status) {
      if (status) {
        $('#editMailBtn').hide();
        $('#updateMailBtn').show();
        $('#backMailBtn').show();
      } else {
        $('#editMailBtn').show();
        $('#updateMailBtn').hide();
        $('#backMailBtn').hide();
      }
    }

    $('#mailConfigForm').validate({
      rules: {
        mail_driver: {
          required: true
        },
        mail_host: {
          required: true
        },
        mail_port: {
          required: true
        },
        mail_username: {
          required: true
        },
        mail_password: {
          required: true
        },
        mail_encryption: {
          required: true
        },
        mail_from_address: {
          required: true
        },
        mail_from_name: {
          required: true
        }
      },
      messages: {
        mail_driver: {
          required: "{{ __('validation.required', ['attribute' => 'Driver']) }}"
        },
        mail_host: {
          required: "{{ __('validation.required', ['attribute' => 'Host']) }}"
        },
        mail_port: {
          required: "{{ __('validation.required', ['attribute' => 'Port']) }}"
        },
        mail_username: {
          required: "{{ __('validation.required', ['attribute' => 'Username']) }}"
        },
        mail_password: {
          required: "{{ __('validation.required', ['attribute' => 'Password']) }}"
        },
        mail_encryption: {
          required: "{{ __('validation.required', ['attribute' => 'Encryption']) }}"
        },
        mail_from_address: {
          required: "{{ __('validation.required', ['attribute' => 'From Address']) }}"
        },
        mail_from_name: {
          required: "{{ __('validation.required', ['attribute' => 'From Name']) }}"
        },
      },
      errorElement: "div",
      errorPlacement: function(error, element) {
        let errorContainer = $(`#${element.attr('id')}-error-container`);
        if (errorContainer.length) {
          error.appendTo(errorContainer);
        } else {
          error.insertAfter(element); // Fallback
        }
      },
      highlight: function(element) {
        $(element).addClass("is-invalid").removeClass("is-valid");
      },
      unhighlight: function(element) {
        $(element).removeClass("is-invalid").addClass("is-valid");
      },
      submitHandler: function(form) {
        const data = $('#mailConfigForm').serialize()
        ajaxFormSubmission("{{ route('admin.update_mail_config') }}", data, function(status) {
          if (status) {
            $('#mailConfigForm .is-valid').removeClass('is-valid');
          }
        });
      }
    });

    $('.select2').select2({
      width: '100%',
      placeHolder: "Select Currrency"
    });

    function initializePhoneInput(selector, validationName, attributeName) {
      const input = document.querySelector(selector);
      if (!input) return;

      const iti = window.intlTelInput(input, {
        allowDropdown: false,
        initialCountry: "in",
        onlyCountries: ["in"],
        strictMode: false,
        loadUtils: () => import("https://cdn.jsdelivr.net/npm/intl-tel-input@25.3.0/build/js/utils.js")
      });

      const container = input.closest('.phone-input-container') || input.parentElement;
      if (container) {
        container.addEventListener('click', function(e) {
          if (e.target !== input) {
            input.focus();
          }
        });
      }

      const form = input.closest("form");
      if (form) {
        form.addEventListener("submit", (event) => {
          if (iti && typeof iti.isValidNumber === 'function' && iti.isValidNumber()) {
            input.value = iti.getNumber();
          }
        });
      }

      jQuery.validator.addMethod(validationName, function(value, element) {
        if (this.optional(element)) return true;
        if (iti && typeof iti.isValidNumber === 'function') {
          const valid = iti.isValidNumber();
          if (valid === true) return true;
        }
        const clean = (value || '').replace(/[\s\-\(\)\.]/g, '');
        return /^(?:(?:\+|0{0,2})91)?[6-9]\d{9}$/.test(clean) || /^\d{10}$/.test(clean);
      }, `{{ __('validation.invalid', ['attribute' => '${attributeName}']) }}`);

      return iti;
    }

    // Usage
    const phoneInputs = [{
        selector: "#site_primary_phone",
        validationName: "validPhone",
        attributeName: "Phone Number"
      },
      {
        selector: "#site_secondary_phone",
        validationName: "validAlternatePhone",
        attributeName: "Alternate Phone Number"
      }
    ];

    // Initialize all phone inputs
    const itis = phoneInputs.map(inputConfig =>
      initializePhoneInput(
        inputConfig.selector,
        inputConfig.validationName,
        inputConfig.attributeName
      )
    );

    $.validator.addMethod("facebook", function(value, element) {
      value = (value || "").toString();
      return this.optional(element) || /^(https?:\/\/)?(www\.)?(facebook\.com|fb\.com)\/[A-Za-z0-9_.-]+\/?$/.test(
        value);
    }, "{{ __('validation.url', ['attribute' => 'Facebook Link']) }}");

    $.validator.addMethod("linkedin", function(value, element) {
      value = (value || "").toString();
      return this.optional(element) || /^(https?:\/\/)?(www\.)?linkedin\.com\/(in|company)\/[A-Za-z0-9_-]+\/?$/.test(
        value);
    }, "{{ __('validation.url', ['attribute' => 'LinkedIn Link']) }}");

    $.validator.addMethod("twitter", function(value, element) {
      value = (value || "").toString();
      return this.optional(element) || /^(https?:\/\/)?(www\.)?(twitter\.com|x\.com)\/[A-Za-z0-9_]+\/?$/.test(value);
    }, "{{ __('validation.url', ['attribute' => 'Twitter/X Link']) }}");

    $.validator.addMethod("youtube", function(value, element) {
      value = (value || "").toString();
      return this.optional(element) ||
        /^(https?:\/\/)?(www\.)?(youtube\.com\/(channel|c|user|watch\?v=)|youtu\.be\/)[A-Za-z0-9_\-]+/.test(value);
    }, "{{ __('validation.url', ['attribute' => 'YouTube Link']) }}");

    $.validator.addMethod("instagram", function(value, element) {
      value = (value || "").toString();
      return this.optional(element) || /^(https?:\/\/)?(www\.)?instagram\.com\/[A-Za-z0-9_.]+\/?$/.test(value);
    }, "{{ __('validation.url', ['attribute' => 'Instagram Link']) }}");

    $.validator.addMethod("googlemap", function(value, element) {
      value = (value || "").toString();
      return this.optional(element) || /^(https?:\/\/)?(www\.)?google\.[a-z.]+\/maps\/embed\?.+/.test(value);
    }, "{{ __('validation.url', ['attribute' => 'Google Map Embed']) }}");

    $.validator.addMethod("googleplay", function(value, element) {
      value = (value || "").toString();
      return this.optional(element) ||
        /^(https?:\/\/)?(www\.)?play\.google\.com\/store\/apps\/details\?id=[a-zA-Z0-9_.-]+(&.*)?\/?$/.test(value);
    }, "{{ __('validation.url', ['attribute' => 'Google Play Store Link']) }}");

    $.validator.addMethod("appstore", function(value, element) {
      value = (value || "").toString();
      return this.optional(element) ||
        /^(https?:\/\/)?(www\.)?(apps\.apple\.com|itunes\.apple\.com)\/[a-zA-Z]{2}\/app\/[a-zA-Z0-9_-]+\/id[0-9]+\/?$/
        .test(value);
    }, "{{ __('validation.url', ['attribute' => 'App Store Link']) }}");
  </script>
@endsection
