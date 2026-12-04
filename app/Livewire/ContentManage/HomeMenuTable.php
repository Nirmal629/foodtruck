<?php

namespace App\Livewire\ContentManage;

use App\Livewire\BaseComponent;
use App\Models\HomeMenu;

class HomeMenuTable extends BaseComponent
{
  public $filename = 'home_menu_items';

  public $columnsWithAliases = [
    'sl'         => 'Sl.',
    'name'       => 'Dish Name',
    'price'      => 'Price',
    'sort_order' => 'Sort Order',
    'status'     => 'Status',
    'created_at' => 'Added On',
  ];

  public function __construct()
  {
    $this->sortColumn = 'sort_order';
    $this->sortDirection = 'ASC';
  }

  public function getQuery($filtered = false)
  {
    $query = HomeMenu::query();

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
    $menuItems = $this->getQuery(true)->paginate($this->perPage);
    $serialNumber = ($menuItems->currentPage() - 1) * $menuItems->perPage() + 1;

    return view('livewire.content-manage.home-menu-table', [
      'menuItems'    => $menuItems,
      'serialNumber' => $serialNumber,
    ]);
  }
}
