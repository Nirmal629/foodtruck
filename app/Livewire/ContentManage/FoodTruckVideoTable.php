<?php

namespace App\Livewire\ContentManage;

use App\Livewire\BaseComponent;
use App\Models\FoodTruckVideo;

class FoodTruckVideoTable extends BaseComponent
{
  public $filename = 'food_truck_videos';

  public $columnsWithAliases = [
    'sl'          => 'Sl.',
    'title'       => 'Title',
    'badge'       => 'Badge',
    'tag'         => 'Tag',
    'sort_order'  => 'Sort Order',
    'status'      => 'Status',
    'created_at'  => 'Added On',
  ];

  public function __construct()
  {
    $this->sortColumn = 'sort_order';
    $this->sortDirection = 'ASC';
  }

  public function getQuery($filtered = false)
  {
    $query = FoodTruckVideo::query();

    if ($filtered) {
      $query->search($this->search)
        ->when($this->startDate && $this->endDate, function ($query) {
          $query->where(function ($q) {
            $q->whereBetween('created_at', [$this->startDate, $this->endDate])
              ->orWhereBetween('updated_at', [$this->startDate, $this->endDate]);
          });
        });
    }

    return $query->orderBy($this->sortColumn, $this->sortDirection)
      ->orderBy('id', 'ASC');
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
    $videos = $this->getQuery(true)->paginate($this->perPage);
    $serialNumber = ($videos->currentPage() - 1) * $videos->perPage() + 1;

    return view('livewire.content-manage.food-truck-video-table', [
      'videos'       => $videos,
      'serialNumber' => $serialNumber,
    ]);
  }
}
