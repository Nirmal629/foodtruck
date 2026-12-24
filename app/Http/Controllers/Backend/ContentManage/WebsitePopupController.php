<?php

namespace App\Http\Controllers\Backend\ContentManage;

use App\Contracts\CommonServiceInterface;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\BulkDestroyRequest;
use App\Http\Requests\Backend\ContentManage\WebsitePopupRequest;
use App\Models\WebsitePopup;
use App\Services\Backend\ContentManage\WebsitePopupService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;

class WebsitePopupController extends Controller
{
  protected string $name = 'Website Popup';
  protected $model = WebsitePopup::class;

  public function __construct(
    protected CommonServiceInterface $commonService,
    protected WebsitePopupService $websitePopupService
  ) {
    view()->share('pageTitle', "Manage {$this->name}s");
  }

  public function index(): View
  {
    return view('backend.pages.content-manage.website-popups.index', [
      'cardHeader' => "{$this->name}s",
    ]);
  }

  public function create(): View
  {
    return view('backend.pages.content-manage.website-popups.form', $this->websitePopupService->getCreateData());
  }

  public function store(WebsitePopupRequest $request): JsonResponse
  {
    return $this->websitePopupService->storeData($request);
  }

  public function edit(int $id): View
  {
    return view('backend.pages.content-manage.website-popups.form', $this->websitePopupService->getEditData($id));
  }

  public function update(WebsitePopupRequest $request, int $id): JsonResponse
  {
    return $this->websitePopupService->updateData($request, $id);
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
