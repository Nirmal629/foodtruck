<?php

namespace App\Http\Controllers\Backend\ContentManage;

use App\Contracts\CommonServiceInterface;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\BulkDestroyRequest;
use App\Http\Requests\Backend\ContentManage\FoodTruckVideoRequest;
use App\Models\FoodTruckVideo;
use App\Services\Backend\ContentManage\FoodTruckVideoService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;

class FoodTruckVideoController extends Controller
{
  protected string $name = 'Food Truck Videos';
  protected $model = FoodTruckVideo::class;

  public function __construct(
    protected CommonServiceInterface $commonService,
    protected FoodTruckVideoService $foodTruckVideoService
  ) {
    view()->share('pageTitle', "Manage {$this->name}");
  }

  public function index(): View
  {
    return view('backend.pages.content-manage.food-truck-videos.index', [
      'cardHeader' => 'Inside Our Food Truck Videos',
    ]);
  }

  public function create(): View
  {
    return view('backend.pages.content-manage.food-truck-videos.form', $this->foodTruckVideoService->getCreateData());
  }

  public function store(FoodTruckVideoRequest $request): JsonResponse
  {
    return $this->foodTruckVideoService->storeData($request);
  }

  public function edit(int $id): View
  {
    return view('backend.pages.content-manage.food-truck-videos.form', $this->foodTruckVideoService->getEditData($id));
  }

  public function update(FoodTruckVideoRequest $request, int $id): JsonResponse
  {
    return $this->foodTruckVideoService->updateData($request, $id);
  }

  public function toggle(int $id): JsonResponse
  {
    return $this->commonService->toggle($this->model, $id);
  }

  public function destroy(int $id): JsonResponse
  {
    return $this->commonService->destroy($this->model, $id);
  }

  public function multidestroy(BulkDestroyRequest $request): JsonResponse
  {
    return $this->commonService->multidestroy($request, $this->model);
  }
}
