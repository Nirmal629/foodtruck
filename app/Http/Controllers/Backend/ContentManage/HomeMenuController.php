<?php

namespace App\Http\Controllers\Backend\ContentManage;

use App\Contracts\CommonServiceInterface;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\BulkDestroyRequest;
use App\Http\Requests\Backend\ContentManage\HomeMenuRequest;
use App\Models\HomeMenu;
use App\Services\Backend\ContentManage\HomeMenuService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;

class HomeMenuController extends Controller
{
  protected string $name = 'Home Menu';
  protected $model = HomeMenu::class;

  public function __construct(
    protected CommonServiceInterface $commonService,
    protected HomeMenuService $homeMenuService
  ) {
    view()->share('pageTitle', "Manage {$this->name}");
  }

  public function index(): View
  {
    return view('backend.pages.content-manage.home-menus.index', [
      'cardHeader' => "{$this->name} Items",
    ]);
  }

  public function create(): View
  {
    return view('backend.pages.content-manage.home-menus.form', $this->homeMenuService->getCreateData());
  }

  public function store(HomeMenuRequest $request): JsonResponse
  {
    return $this->homeMenuService->storeData($request);
  }

  public function edit(int $id): View
  {
    return view('backend.pages.content-manage.home-menus.form', $this->homeMenuService->getEditData($id));
  }

  public function update(HomeMenuRequest $request, int $id): JsonResponse
  {
    return $this->homeMenuService->updateData($request, $id);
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
