<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;

// use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function productsDashboard()
    {
        $totalProducts = Product::count();
        $activeCount = Product::where('status', 'active')->count();
        $disabledCount = Product::where('status', 'disabled')->count();
        $deletedCount = Product::onlyTrashed()->count(); // soft deleted

        return view('dashboard', compact('totalProducts', 'activeCount', 'disabledCount', 'deletedCount'));
    }

    public function ordersDashboard()
{
    // Orders counts
    $totalOrders    = Order::count();
    $orderedCount   = Order::where('status', 'ordered')->count();
    $reviewedCount  = Order::where('status', 'reviewed')->count();
    $refundedCount  = Order::where('status', 'refunded')->count();
    $completedCount = Order::where('status', 'completed')->count();
    $canceledCount  = Order::where('status', 'canceled')->count();
    $onHoldCount    = Order::where('status', 'on_hold')->count();
    $scamedCount    = Order::where('status', 'scamed')->count();
    $deletedCount   = Order::onlyTrashed()->count(); // soft deleted orders

    // Products counts
    $totalProducts  = Product::count();
    $activeCount    = Product::where('status', 'active')->count();
    $disabledCount  = Product::where('status', 'disabled')->count();
    $deletedProductsCount = Product::onlyTrashed()->count();

    // Commissions
    $unpaidCommissionCount = Order::where('commission_status', 'unpaid')->count();
    $paidCommissionCount   = Order::where('commission_status', 'paid')->count();
    $totalCommissionCount  = $unpaidCommissionCount + $paidCommissionCount;

    return view('dashboard', compact(
        'totalOrders', 'orderedCount', 'reviewedCount', 'refundedCount',
        'completedCount', 'canceledCount', 'onHoldCount', 'scamedCount', 'deletedCount',
        'totalProducts', 'activeCount', 'disabledCount', 'deletedProductsCount',
        'unpaidCommissionCount', 'paidCommissionCount', 'totalCommissionCount'
    ));
}


}
