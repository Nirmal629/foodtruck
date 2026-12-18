<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\AddtoCartRequest;
use App\Http\Requests\Frontend\ProductVariantIDRequest;
use App\Http\Requests\Frontend\UpdateCartQuantityRequest;
use App\Services\Frontend\CartService;
use Illuminate\Http\{JsonResponse, RedirectResponse, Request};
use Illuminate\View\View;

class CartController extends Controller
{
  public function __construct(protected CartService $cartService) {}

  public function index(): View
  {
    return view('frontend.pages.cart.index', $this->cartService->getCartData());
  }

  public function count(): JsonResponse
  {
    return response()->json($this->cartService->getCounts());
  }

  public function isInCart(ProductVariantIDRequest $request): JsonResponse
  {
    return response()->json(['in_cart' => $this->cartService->isInCart($request->product_variant_id)]);
  }

  public function add(AddtoCartRequest $request): RedirectResponse|JsonResponse
  {
    return $this->cartService->addToCart($request->validated(), $request->input('action', 'add_to_cart'), $request);
  }

  public function addHomeMenu(Request $request): RedirectResponse|JsonResponse
  {
    $validated = $request->validate([
      'home_menu_id' => ['required', 'integer', 'exists:home_menus,id'],
      'plate_type' => ['nullable', 'string', 'in:half,full'],
      'quantity' => ['nullable', 'integer', 'min:1', 'max:50'],
    ]);

    return $this->cartService->addHomeMenuToCart(
      (int) $validated['home_menu_id'],
      $validated['plate_type'] ?? null,
      (int) ($validated['quantity'] ?? 1),
      $request
    );
  }

  public function remove(ProductVariantIDRequest $request): RedirectResponse
  {
    $this->cartService->removeFromCart($request->product_variant_id);
    return back()->with('success', 'Item removed from cart.');
  }


  public function updateQuantity(UpdateCartQuantityRequest $request): RedirectResponse
  {
    // dd($request->product_variant_id, $request->quantity);
    return $this->cartService->updateQuantity($request->product_variant_id, $request->quantity);
  }

  public function clear(): RedirectResponse
  {
    $this->cartService->clearCart();
    return back()->with('success', 'Cart cleared.');
  }
}
