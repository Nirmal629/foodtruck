<?php

namespace App\Services\Backend\Reports;

use App\Models\Order;
use Illuminate\Support\Str;

class SalesAnalyticsService
{
  public function __construct() {}

  public function viewData()
  {
    return [
      'pageTitle' => 'Sales Analytics',
      'cardHeader' => 'Sales Analytics',
    ];
  }

  public function getSaleStatusJson($dateRange)
  {
    $start = \Carbon\Carbon::parse($dateRange->start_date)->startOfDay();
    $end = \Carbon\Carbon::parse($dateRange->end_date)->endOfDay();
    $isDaily = $start->diffInDays($end) <= 45;

    if ($isDaily) {
      $rows = Order::query()
        ->selectRaw('DATE(created_at) as period_key')
        ->selectRaw('COUNT(*) as order_count')
        ->selectRaw('SUM(net_total) as total_sales')
        ->where('payment_status', 1)
        ->whereBetween('created_at', [$start, $end])
        ->groupByRaw('DATE(created_at)')
        ->orderByRaw('DATE(created_at)')
        ->get()
        ->keyBy('period_key');

      $totalSales = [];
      $orderCounts = [];
      $cursor = $start->copy();
      while ($cursor->lte($end)) {
        $key = $cursor->format('Y-m-d');
        $ts = \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $key . ' 12:00:00', 'UTC')->getTimestampMs();
        $row = $rows->get($key);
        $totalSales[] = [$ts, $row ? round((float) $row->total_sales, 2) : 0];
        $orderCounts[] = [$ts, $row ? (int) $row->order_count : 0];
        $cursor->addDay();
      }
    } else {
      $rows = Order::query()
        ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') as period_key")
        ->selectRaw('COUNT(*) as order_count')
        ->selectRaw('SUM(net_total) as total_sales')
        ->where('payment_status', 1)
        ->whereBetween('created_at', [$start, $end])
        ->groupByRaw("DATE_FORMAT(created_at, '%Y-%m')")
        ->orderByRaw("DATE_FORMAT(created_at, '%Y-%m')")
        ->get()
        ->keyBy('period_key');

      $totalSales = [];
      $orderCounts = [];
      $cursor = $start->copy()->startOfMonth();
      $endMonth = $end->copy()->startOfMonth();
      while ($cursor->lte($endMonth)) {
        $key = $cursor->format('Y-m');
        $ts = \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $key . '-15 12:00:00', 'UTC')->getTimestampMs();
        $row = $rows->get($key);
        $totalSales[] = [$ts, $row ? round((float) $row->total_sales, 2) : 0];
        $orderCounts[] = [$ts, $row ? (int) $row->order_count : 0];
        $cursor->addMonthNoOverflow();
      }
    }

    return response()->json([
      'series' => [
        [
          'name' => 'Revenue (₹)',
          'type' => 'column',
          'data' => $totalSales
        ],
        [
          'name' => 'Paid Orders',
          'type' => 'line',
          'data' => $orderCounts
        ]
      ],
      'meta' => [
        'granularity' => $isDaily ? 'daily' : 'monthly',
      ],
      'chart' => [
        'height' => 315,
        'type' => 'line',
        'zoom' => [
          'enabled' => true,
          'type' => 'x',
          'autoScaleYaxis' => false,
        ],
        'toolbar' => [
          'show' => true,
          'autoSelected' => 'zoom',
          'export' => [
            'csv' => [
              'filename' => 'sales-status-' . date('Y-m-d H:i:s')
            ],
          ],
          'tools' => [
            'download' => false,
            'selection' => true,
            'zoom' => true,
            'zoomin' => true,
            'zoomout' => true,
            'pan' => true,
            'reset' => true,
          ]
        ]
      ],
      'stroke' => [
        'width' => [0, 3],
        'curve' => 'smooth',
      ],
      'markers' => [
        'size' => [0, 4],
      ],
      'dataLabels' => [
        'enabled' => true
      ],
      'xaxis' => [
        'type' => 'datetime',
      ],
      'yaxis' => [
        [
          'title' => ['text' => 'Revenue (₹)']
        ],
        [
          'opposite' => true,
          'title' => ['text' => 'Paid Orders']
        ]
      ],
      'colors' => ['#182230', '#0f766e'],
      'legend' => [
        'position' => 'top',
        'horizontalAlign' => 'left'
      ]
    ]);
  }

  public function getTopSellingProducts($dateRange)
  {
    $topVariants = Order::topSellingProducts([$dateRange->start_date, $dateRange->end_date . ' 23:59:59']);
    $categories = [];
    $orderCounts = [];
    $revenues = [];

    foreach ($topVariants as $item) {
      $rawName = trim((string) ($item->product_name ?? 'Unnamed Product'));
      if (preg_match('/-\d{2}-/', $rawName)) {
        $cleanSku = preg_replace('/-\d{2}-.*$/', '', $rawName);
        $variantName = Str::title(str_replace(['-', '_'], ' ', strtolower($cleanSku)));
      } else {
        $variantName = $rawName;
      }
      $categories[] = Str::limit($variantName, 40);
      $orderCounts[] = (int) $item->order_count;
      $revenues[] = round((float) ($item->total_revenue ?? 0), 2);
    }

    return response()->json([
      'series' => [
        [
          'name' => 'Units Sold',
          'data' => $orderCounts
        ]
      ],
      'meta' => [
        'revenues' => $revenues
      ],
      'chart' => [
        'type' => 'bar',
        'height' => 330,
        'toolbar' => [
          'show' => false,
          'export' => [
            'csv' => [
              'filename' => 'top-selling-products-' . date('Y-m-d H:i:s')
            ],
          ],
        ],
      ],
      'xaxis' => [
        'categories' => $categories,
        'title' => ['text' => 'Units Sold']
      ],
      'plotOptions' => [
        'bar' => [
          'horizontal' => true,
          'barHeight' => '64%',
          'distributed' => true
        ]
      ],
      'dataLabels' => [
        'enabled' => true
      ],
      'colors' => ['#182230', '#0f766e', '#0369a1', '#d97706', '#475467', '#334155'],
      'legend' => [
        'show' => false
      ]
    ]);
  }
}
