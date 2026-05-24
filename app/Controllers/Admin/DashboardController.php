<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\DB;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;

class DashboardController extends Controller
{
    public function index(): never
    {
        $om = new Order();
        $totalRevenue = $om->totalRevenue();
        $totalTax     = $om->totalTax();
        $totalOrders  = (int) (DB::fetch("SELECT COUNT(*) AS c FROM orders WHERE status='paid'")['c'] ?? 0);
        $totalUsers   = (new User())->count();
        $totalProducts = (new Product())->count();
        $daily        = $om->dailySales(14);
        $top          = $om->topProducts(5);
        $recentOrders = DB::fetchAll(
            'SELECT o.*, u.email AS user_email FROM orders o JOIN users u ON u.id = o.user_id ORDER BY o.created_at DESC LIMIT 6'
        );

        $this->adminView('admin/dashboard', [
            'totalRevenue'  => $totalRevenue,
            'totalTax'      => $totalTax,
            'totalOrders'   => $totalOrders,
            'totalUsers'    => $totalUsers,
            'totalProducts' => $totalProducts,
            'daily'         => $daily,
            'top'           => $top,
            'recentOrders'  => $recentOrders,
        ]);
    }

    public function reports(): never
    {
        $om = new Order();
        $daily   = $om->dailySales(30);
        $monthly = DB::fetchAll(
            DB::driver() === 'sqlite'
                ? "SELECT strftime('%Y-%m', created_at) AS m, COALESCE(SUM(total),0) AS revenue, COUNT(*) AS orders FROM orders WHERE status='paid' GROUP BY m ORDER BY m DESC LIMIT 12"
                : "SELECT DATE_FORMAT(created_at,'%Y-%m') AS m, COALESCE(SUM(total),0) AS revenue, COUNT(*) AS orders FROM orders WHERE status='paid' GROUP BY m ORDER BY m DESC LIMIT 12"
        );
        $top = $om->topProducts(10);

        $this->adminView('admin/reports', [
            'daily'   => $daily,
            'monthly' => $monthly,
            'top'     => $top,
            'revenue' => $om->totalRevenue(),
            'tax'     => $om->totalTax(),
        ]);
    }
}
