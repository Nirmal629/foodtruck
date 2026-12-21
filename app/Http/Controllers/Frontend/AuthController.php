<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\Auth\{ForgotPasswordRequest, LoginRequest, OtpRequest, RegisterRequest, ResetPasswordRequest, SignupRequest};
use App\Models\{Cart, ProductVariant, User, UserActivity, Verification};
use App\Services\Frontend\AuthService;
use App\Traits\UserAgentTrait;
use Carbon\Carbon;
use Illuminate\Http\{JsonResponse, RedirectResponse, Request};
use Illuminate\Support\Facades\{Auth, DB, Log, Password};
use Illuminate\View\View;
use Laravel\Socialite\Facades\Socialite;
use Vinkla\Hashids\Facades\Hashids;
use App\Services\Frontend\BannerService;
use App\Services\Frontend\SeoService;
use App\Services\UserAgentService;
use App\Services\LoginService;


class AuthController extends Controller
{
  use UserAgentTrait;
  /**
   * Show the registration form.
   */

  public function __construct(protected BannerService $bannerService, protected UserAgentService $userAgentService) {}
  public function showRegisterForm(): View
  {
    $brand = SeoService::sanitizeBrandText(siteName(), 'TingTong Thela') ?: 'TingTong Thela';
    $data = [];
    $data['title'] = 'Register';
    $data['meta_title'] = "Create Account | {$brand}";
    $data['meta_description'] = "Create your {$brand} account to order fresh street food online, save delivery addresses, and track your orders live.";
    $data['meta_keywords'] = "register, sign up, {$brand}, food truck, street food";
    $data['showDisclaimer'] = false;
    $data['login_page_banner'] = $this->bannerService->getBanner('login_page_banner', true);
    return view('frontend.pages.user.auth.register', $data);
  }

  public function showVerifyEmailForm(): View|RedirectResponse
  {
    $sessionUserId = session('user_id');
    if (!$sessionUserId) {
      return redirect()->route('register')->with('error', 'Please register first to verify your email.');
    }

    $decoded = Hashids::decode((string) $sessionUserId);
    $user = !empty($decoded[0]) ? User::find($decoded[0]) : null;
    if (!$user) {
      session()->forget(['user_id', 'otp_pending_email']);
      return redirect()->route('register')->with('error', 'Verification session expired. Please register again.');
    }

    return view('frontend.pages.user.auth.verify-email', [
      'title'             => 'Verify Your Email',
      'pendingEmail'      => session('otp_pending_email', $user->email),
      'login_page_banner' => $this->bannerService->getBanner('login_page_banner', true),
    ]);
  }

  public function showLoginRegisterForm(): View
  {
    $brand = SeoService::sanitizeBrandText(siteName(), 'TingTong Thela') ?: 'TingTong Thela';
    $banner = $this->bannerService->getBanner('login_page_banner', true);
    $bannerSettings = json_decode($banner['settings'] ?? '{}', true) ?: [];
    $bannerImage = !empty($bannerSettings['image']) ? asset(config('defaults.banner_image_path') . $bannerSettings['image']) : null;

    $data = [];
    $data['title'] = 'Login';
    $data['meta_title'] = "Login | {$brand}";
    $data['meta_description'] = "Sign in to your {$brand} account to order fresh street-food favorites, view order history, and track live delivery countdowns.";
    $data['meta_keywords'] = "login, sign in, {$brand}, street food order, online food truck";
    $data['og_image'] = $bannerImage;
    $data['showDisclaimer'] = false;
    $data['login_page_banner'] = $banner;

    $previousUrl = url()->previous();
    $currentUrl  = request()->fullUrl();
    if ($previousUrl && $previousUrl !== $currentUrl) {
      session()->put('intended_url', $previousUrl);
    }
    return view('frontend.pages.user.auth.login-register', $data);
  }

  public function signin(LoginRequest $request, AuthService $authService): JsonResponse
  {
    return $this->login($request, $authService);
  }

  public function verifyotp(OtpRequest $request): JsonResponse
  {
    $sessionUserId = session('user_id');
    if (!$sessionUserId) {
      return response()->json([
        'success' => false,
        'message' => 'Your verification session expired. Please register again.',
      ], 422);
    }

    $decoded = Hashids::decode((string) $sessionUserId);
    $userID = $decoded[0] ?? null;
    if (!$userID) {
      return response()->json([
        'success' => false,
        'message' => __('response.not_found', ['item' => 'User']),
      ], 404);
    }

    $verification = Verification::where('user_id', $userID)
      ->where('email_otp', $request->otp)
      ->first();

    if (!$verification) {
      return response()->json([
        'success' => false,
        'message' => __('response.otp.error.invalid'),
      ], 422);
    }

    if ($verification->updated_at->addMinutes((int) config('app.otp_expiry', 10)) < now()) {
      return response()->json([
        'success' => false,
        'message' => __('response.otp.error.expired'),
      ], 422);
    }

    $verification->update(['email_otp' => null]);

    $user = User::find($userID);
    if (!$user) {
      return response()->json([
        'success' => false,
        'message' => __('response.not_found', ['item' => 'User']),
      ], 404);
    }

    $isNewRegistrationVerification = empty($user->email_verified_at);
    $user->forceFill([
      'email_verified_at' => $user->email_verified_at ?? now(),
      'status'            => 1,
    ])->save();

    session()->forget(['user_id', 'otp_pending_email']);
    Auth::guard('web')->login($user);
    UserActivity::insertAgentActivity($this->getUserAgent($request));
    $this->syncGuestCartToUser();

    if ($isNewRegistrationVerification) {
      $brandName = function_exists('siteName') ? siteName() : config('app.name', 'TingTong Thela');
      dispatch(static function () use ($user, $brandName) {
        try {
          if (app()->bound('EmailService')) {
            app('EmailService')->sendEmail($user->email, "Welcome to {$brandName}!", 'emails.frontend.welcome', ['user' => $user], [], []);
          }
        } catch (\Throwable $e) {
          Log::warning("Failed to send welcome email to {$user->email}: " . $e->getMessage());
        }
      })->afterResponse();
    }

    // Used to set location pincode after OTP verification
    if (session()->has('user_pincode')) {
      $address = Auth::user()->addresses()->where('primary', 1)->first();
      if ($address) {
        $address->update(['pin' => session('user_pincode')['Pincode'], 'city' => session('user_pincode')['Name']]);
      }
    }
    session([
      'user_pincode' => [
        'Name'    => Auth::user()->addresses()->where('primary', 1)->value('city'),
        'Pincode' => Auth::user()->addresses()->where('primary', 1)->value('pin'),
      ]
    ]);

    session(['user_addresses' => Auth::user()->addresses]);

    $redirectUrl = session('intended_url') ?: route('category.list');

    return response()->json([
      'success' => true,
      'message' => 'Email verified successfully! Welcome aboard.',
      'redirect' => $redirectUrl
    ]);
  }

  /**
   * Handle user registration (step 1: save pending account & send email OTP).
   */
  public function register(RegisterRequest $request, AuthService $authService): JsonResponse
  {
    try {
      $user = $authService->register($request->validated());

      session([
        'user_id'           => Hashids::encode($user->id),
        'otp_pending_email' => $user->email,
      ]);

      LoginService::sendEmailOTP($user, null, 'registration');

      return response()->json([
        'success'      => true,
        'requires_otp' => true,
        'email'        => $user->email,
        'redirect'     => route('verify.email.form'),
        'message'      => 'A 6-digit verification code has been sent to your email.',
      ]);
    } catch (\Illuminate\Http\Exceptions\HttpResponseException $e) {
      return $e->getResponse();
    } catch (\Illuminate\Validation\ValidationException $e) {
      $errors = $e->errors();
      $firstError = collect($errors)->flatten()->first() ?? 'Registration failed.';
      return response()->json([
        'success' => false,
        'message' => $firstError,
        'errors'  => $errors,
      ], 422);
    } catch (\Illuminate\Database\QueryException $e) {
      Log::error('Registration database error: ' . $e->getMessage());
      $message = 'Unable to create account. Please check your details and try again.';
      if (str_contains($e->getMessage(), 'users_email_unique')) {
        $message = 'This email is already registered.';
      } elseif (str_contains($e->getMessage(), 'users_phone_unique')) {
        $message = 'This phone number is already registered.';
      }
      return response()->json([
        'success' => false,
        'message' => $message,
      ], 422);
    } catch (\Exception $e) {
      Log::error('Registration error: ' . $e->getMessage());
      return response()->json([
        'success' => false,
        'message' => 'Unable to create account. Please try again later.',
      ], 422);
    }
  }



  /**
   * Show the login form.
   */
  public function showLoginForm(): View
  {
    $data = [];

    $data['title'] = 'Login';
    $data['login_page_banner'] = $this->bannerService->getBanner('login_page_banner', true);

    return view('frontend.pages.user.auth.login', $data);
  }

  /**
   * Handle user login.
   */
  public function login(LoginRequest $request, AuthService $authService): JsonResponse
  {
    try {
      $user = $authService->login($request->validated());

      $remember = $request->filled('remember');

      Auth::guard('web')->login($user, $remember);

      UserActivity::insertAgentActivity($this->getUserAgent($request));

      $this->syncGuestCartToUser();

      // Used to set location pincode after login
      if (session()->has('user_pincode')) {
        $address = Auth::guard('web')->user()->addresses()->where('primary', 1)->first();
        if ($address) {
          $address->update(['pin' => session('user_pincode')['Pincode'], 'city' => session('user_pincode')['Name']]);
        }
      }

      if (Auth::guard('web')->user()->addresses()->where('primary', 1)->exists()) {
        session([
          'user_pincode' => [
            'Name'    => Auth::guard('web')->user()->addresses()->where('primary', 1)->value('city'),
            'Pincode' => Auth::guard('web')->user()->addresses()->where('primary', 1)->value('pin'),
          ]
        ]);
      }

      session(['user_addresses' => Auth::guard('web')->user()->addresses]);

      $redirectUrl = route('category.list');

      return response()->json([
        'success' => true,
        'message' => 'Logged in successfully! Redirecting...',
        'redirect' => $redirectUrl,
      ]);
    } catch (\Illuminate\Http\Exceptions\HttpResponseException $e) {
      return $e->getResponse();
    } catch (\Illuminate\Validation\ValidationException $e) {
      $errors = $e->errors();
      $firstError = collect($errors)->flatten()->first() ?? 'Invalid email or password.';
      return response()->json([
        'success' => false,
        'message' => $firstError,
        'errors'  => $errors,
      ], 422);
    } catch (\Exception $e) {
      Log::error('Login error: ' . $e->getMessage());
      return response()->json([
        'success' => false,
        'message' => 'Something went wrong. Please try again later.',
      ], 500);
    }
  }

  public function resendotp(Request $request): JsonResponse
  {
    $user = null;
    $sessionUserId = session('user_id');
    if ($sessionUserId) {
      $decoded = Hashids::decode((string) $sessionUserId);
      if (!empty($decoded[0])) {
        $user = User::find($decoded[0]);
      }
    }

    if (!$user && $request->filled('email')) {
      $user = User::where('email', strtolower(trim((string) $request->email)))->first();
    }

    if (!$user) {
      return response()->json([
        'success' => false,
        'message' => 'User session not found. Please submit registration again.',
      ], 404);
    }

    session([
      'user_id'           => Hashids::encode($user->id),
      'otp_pending_email' => $user->email,
    ]);

    LoginService::sendEmailOTP($user, null, 'registration');

    return response()->json([
      'success' => true,
      'message' => 'A new 6-digit verification code has been sent to your email.',
    ]);
  }

  /**
   * Redirect to Google for social login.
   */
  public function redirectToGoogle(): RedirectResponse
  {
    return Socialite::driver('google')->redirect();
  }

  /**
   * Handle callback from Google after social login.
   */
  public function handleGoogleCallback(): RedirectResponse
  {
    try {
      $googleUser = Socialite::driver('google')->stateless()->user();

      if (!$googleUser->getEmail()) {
        throw new \Exception('Google account email not found');
      }

      $nameParts = explode(' ', $googleUser->getName());
      $firstName = $nameParts[0] ?? '';
      $middleName = count($nameParts) === 3 ? $nameParts[1] : '';
      $lastName = end($nameParts);

      // Check if user exists
      $user = User::where('email', $googleUser->getEmail())->first();


      if ($user && $user->status == 2) {
        return redirect()->route('signuplogin')->with('error', 'Account Suspended By Admin');
      }

      if (!$user) {
        // Create new user
        $user = User::create([
          'first_name'   => $firstName,
          'middle_name'  => $middleName,
          'last_name'    => $lastName,
          'email'      => $googleUser->getEmail(),
          'password'    => bcrypt(uniqid()),
        ]);

        // Mail::to($user->email)->send(new WelcomeUserMail($user));

        $view = 'emails.frontend.welcome';
        $data = [
          'user' => $user,
        ];
        $subject = 'Welcome to Mayuri Store!';
        $cc = [];
        $bcc = [];
        app('EmailService')->sendEmail($user->email, $subject, $view, $data, $cc, $bcc);
      }

      Auth::login($user);

      $this->syncGuestCartToUser();

      $redirectUrl = route('category.list');

      return redirect()->to($redirectUrl);
    } catch (\Exception $e) {
      Log::error('Google login error: ' . $e->getMessage());
      return redirect()->route('signuplogin')->with('error', 'Failed to login with Google');
    }
  }

  /**
   * Sync guest cart from session to user's cart in the database.
   */
  public function syncGuestCartToUser(): bool
  {
    if (!Auth::check()) {
      return false; // No user logged in, nothing to sync
    }

    $guestCart = session()->pull('guest_cart', []);

    if (empty($guestCart)) {
      return true; // No guest cart to sync
    }

    $userId = Auth::id();

    try {
      DB::transaction(function () use ($guestCart, $userId) {
        foreach ($guestCart as $item) {
          // Validate required fields exist
          if (!isset($item['product_variant_id'])) {
            continue;
          }

          // Check if product variant exists
          if (!ProductVariant::where('id', $item['product_variant_id'])->exists()) {
            continue;
          }

          Cart::updateOrCreate(
            [
              'user_id' => $userId,
              'product_variant_id' => $item['product_variant_id'],
              'is_saved_for_later' => $item['is_saved_for_later'] ?? false,
            ],
            [
              'quantity' => $item['quantity'] ?? 1,
              'created_by' => $userId,
              'updated_by' => $userId,
            ]
          );
        }
      });

      return true;
    } catch (\Exception $e) {
      Log::error('Cart sync failed: ' . $e->getMessage(), [
        'user_id' => Auth::id(),
        'exception' => $e
      ]);
      return false;
    }
  }

  /**
   * Logout the user and redirect to home.
   */
  public function logout(Request $request, AuthService $authService): RedirectResponse
  {
    $authService->logout($request);

    return redirect()->route('home')->with('success', 'You have been logged out successfully.');
  }

  /**
   * Show forgot password form.
   */
  public function showForgotPasswordForm(): View
  {
    $data = [];

    $data['title'] = 'Forgot Password';

    return view('frontend.pages.user.auth.password-forgot', $data);
  }

  /**
   * Send password reset link to user's email.
   */
  public function sendResetLinkEmail(ForgotPasswordRequest $request, AuthService $authService): JsonResponse
  {
    try {
      $status = $authService->sendCustomPasswordResetLink($request->email);

      if ($status === Password::RESET_LINK_SENT) {
        return response()->json([
          'success' => true,
          'message' => 'Password reset link has been sent to your email.',
          'redirect' => route('signuplogin'),
        ]);
      }

      return response()->json([
        'success' => false,
        'message' => 'We couldn’t find an account with that email.',
      ], 422);
    } catch (\Exception $e) {
      return response()->json([
        'success' => false,
        'message' => 'Something went wrong. Please try again later.',
      ], 500);
    }
  }

  /**
   * Show password reset form.
   */
  public function showResetForm($token): View
  {
    $data = [];

    $data['title'] = 'Reset Password';

    $data['token'] = $token;

    $verification = Verification::where('token', $data['token'])
      ->latest()
      ->first();

    if (!$verification) {
      return view('frontend.errors.404', ['message' => 'This link has expired or is no longer valid. Please request a new password reset link.']);
    }

    // Check token expiry (1 hour)
    $updatedAt = Carbon::parse($verification->updated_at);
    if ($updatedAt->diffInMinutes(now()) > 60) {
      return view('frontend.errors.404', ['message' => 'This link has expired or is no longer valid. Please request a new password reset link.']);
    }

    return view('frontend.pages.user.auth.password-reset', $data);
  }

  /**
   * Handle password reset.
   */
  public function resetPassword(ResetPasswordRequest $request, AuthService $authService): JsonResponse
  {
    try {
      $authService->resetPassword($request->validated());

      return response()->json([
        'success' => true,
        'message' => 'Your password has been reset successfully.',
        'redirect' => route('signuplogin'),
      ]);
    } catch (\Exception $e) {
      return response()->json([
        'success' => false,
        'message' => $e->getMessage() ?: 'Something went wrong. Please try again.',
      ], 422);
    }
  }
}
