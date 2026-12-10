<?php

namespace App\Http\Controllers\Backend\ProductManage;

use App\Contracts\CommonServiceInterface;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\BulkDestroyRequest;
use App\Http\Requests\Backend\ProductManage\ProductRequest;
use App\Models\Product;
use App\Services\Backend\Product\ProductService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
  protected string $name = 'Products';
  protected $model = Product::class;

  public function __construct(
    protected CommonServiceInterface $commonService,
    protected ProductService $productService
  ) {
    view()->share('pageTitle', 'Manage ' . $this->name);
  }

  public function index(): View
  {
    return view('backend.pages.product-manage.products.index', ['cardHeader' => $this->name . ' List']);
  }

  public function create(): View
  {
    return view('backend.pages.product-manage.products.form', $this->productService->getCreateData());
  }

  public function edit(string $id = ''): View
  {
    return view('backend.pages.product-manage.products.form', $this->productService->getEditData($id));
  }

  public function store(ProductRequest $request): JsonResponse
  {
    return $this->productService->saveDish($request);
  }

  public function update(ProductRequest $request, string $id = ''): JsonResponse
  {
    return $this->productService->saveDish($request, (int) $id);
  }

  public function destroy(string $id): JsonResponse
  {
    return $this->commonService->destroy($this->model, $id);
  }

  public function toggle($id): JsonResponse
  {
    return $this->commonService->toggle($this->model, $id);
  }

  public function multiDestroy(Request $request): JsonResponse
  {
    if ($request->boolean('delete_all')) {
      return Product::removeAll();
    }

    $bulkRequest = app(BulkDestroyRequest::class);
    return $this->commonService->multidestroy($bulkRequest, $this->model);
  }
}
