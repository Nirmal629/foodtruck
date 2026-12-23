<?php

namespace App\Livewire\ContentManage;

use App\Livewire\BaseComponent;
use App\Models\WebsitePopup;

class WebsitePopupTable extends BaseComponent
{
  public $filename = 'website_popups';

  public $columnsWithAliases = [
    'sl'               => 'Sl.',
    'title'            => 'Popup Title',
    'device_type'      => 'Target Screen',
    'duration_seconds' => 'Duration (s)',
    'status'           => 'Status',
    'created_at'       => 'Added On',
  ];

  public function __construct()
  {
    $this->sortColumn = 'id';
    $this->sortDirection = 'DESC';
  }

  public function getQuery($filtered = false)
  {
    $query = WebsitePopup::query();

    if ($filtered) {
      $query->search($this->search)
        ->when($this->startDate && $this->endDate, function ($query) {
          $query->where(function ($q) {
            $q->whereBetween('created_at', [$this->startDate, $this->endDate])
              ->orWhereBetween('updated_at', [$this->startDate, $this->endDate]);
          });
        });
    }

    return $query->orderBy($this->sortColumn, $this->sortDirection);
  }

  public function exportToCSV($filtered = false)
  {
    return $this->exportCSVTrait(
      $this->getQuery($filtered),
      $this->columnsWithAliases,
      $this->sortColumn,
      $this->sortDirection,
      $this->filename
    );
  }

  public function render()
  {
    $popups = $this->getQuery(true)->paginate($this->perPage);
    $serialNumber = ($popups->currentPage() - 1) * $popups->perPage() + 1;

    return view('livewire.content-manage.website-popup-table', [
      'popups'       => $popups,
      'serialNumber' => $serialNumber,
    ]);
  }
}
