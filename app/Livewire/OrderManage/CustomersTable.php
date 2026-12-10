<?php

namespace App\Livewire\OrderManage;

use App\Livewire\BaseComponent;
use App\Models\User;
use App\Models\UserActivity;

class CustomersTable extends BaseComponent
{
  public $filename = '';
  public bool $canEditRow = true;
  public bool $canDeleteRow = true;

  public $columnsWithAliases = [
    'sl'                                => 'Sl.',
    'full_name'                         => 'Name',
    'email'                             => 'Email',
    'phone'                             => 'Phone',
    'status_text'  => 'Status',
    'last_login'                            => 'Last Login',
    'created_at'                        => 'Joined Date',
  ];
  public function __construct()
  {
    $this->sortColumn = 'email';
    $this->sortDirection = 'DESC';
  }

  public function mount()
  {
    $adminId = auth('admin')->id();
    if ($adminId) {
      $role = \App\Models\AdminRole::getRole($adminId);
      if ($role && (int) $role->id === 1) {
        $this->canEditRow = true;
        $this->canDeleteRow = true;
      } elseif ($role) {
        $this->canEditRow = \App\Models\RolePermission::hasPermission($role->id, 'admin.customers.edit');
        $this->canDeleteRow = \App\Models\RolePermission::hasPermission($role->id, 'admin.customers.delete');
      } else {
        $this->canEditRow = false;
        $this->canDeleteRow = false;
      }
    }
  }

  public function sortByCol($field)
  {
    parent::sortByCol($field);
    $this->resetPage();
  }

  public function updatedPerPage()
  {
    $allowed = [10, 20, 50, 100];
    $this->perPage = in_array((int) $this->perPage, $allowed, true) ? (int) $this->perPage : 10;
    $this->resetPage();
  }

  public function getQuery($filtered = false, $includeLastLoginSubquery = false)
  {
    $query = User::select([
      'users.id',
      'users.first_name',
      'users.middle_name',
      'users.last_name',
      'users.email',
      'users.phone',
      'users.status',
      'users.avatar',
      'users.created_at',
      'users.updated_at',
    ])->whereIn('users.status', [1, 2]);

    if ($includeLastLoginSubquery || $this->sortColumn === 'last_login') {
      $query->withMax('userActivity as last_login', 'created_at');
    }

    if ($filtered) {
      $search = trim((string) $this->search);
      $query->search($search)
        ->when($this->startDate && $this->endDate, function ($query) {
          $query->where(function ($q) {
            $q->whereBetween('users.created_at', [$this->startDate, $this->endDate])
              ->orWhereBetween('users.updated_at', [$this->startDate, $this->endDate]);
          });
        });
    }

    $direction = strtoupper((string) $this->sortDirection) === 'ASC' ? 'ASC' : 'DESC';

    $query->when(in_array($this->sortColumn, ['first_name', 'middle_name', 'last_name', 'email', 'phone', 'status', 'created_at', 'updated_at', 'last_login'], true), function ($q) use ($direction) {
      $q->orderBy($this->sortColumn, $direction);
    }, function ($q) {
      $q->orderBy('users.created_at', 'desc');
    });

    return $query;
  }


  public function exportToCSV($filtered = false)
  {
    return $this->exportCSVTrait($this->getQuery($filtered, true), $this->columnsWithAliases, $this->sortColumn, $this->sortDirection, $this->filename);
  }

  public function render()
  {
    $allowed = [10, 20, 50, 100];
    $perPage = in_array((int) $this->perPage, $allowed, true) ? (int) $this->perPage : 10;

    $customers = $this->getQuery(true)->paginate($perPage);
    if ($customers->isEmpty() && $customers->currentPage() > 1) {
      $this->setPage(max(1, $customers->lastPage()));
      $customers = $this->getQuery(true)->paginate($perPage);
    }

    if ($this->sortColumn !== 'last_login' && $customers->isNotEmpty()) {
      $lastLogins = UserActivity::whereIn('user_id', $customers->pluck('id')->all())
        ->selectRaw('user_id, MAX(created_at) as last_login')
        ->groupBy('user_id')
        ->pluck('last_login', 'user_id');

      foreach ($customers->getCollection() as $customer) {
        $customer->setAttribute('last_login', $lastLogins->get($customer->id));
      }
    }

    $serialNumber = ($customers->currentPage() - 1) * $customers->perPage() + 1;

    return view('livewire.order-manage.customers-table', ['customers' => $customers, 'serialNumber' => $serialNumber]);
  }
}
