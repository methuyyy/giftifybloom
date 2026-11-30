<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalAdmins = User::where('role', 'admin')->count();
        $totalSuperAdmins = User::where('role', 'super_admin')->count();
        $totalCustomers = User::whereIn('role', ['customer', 'user'])->count();
        $verifiedCustomers = User::whereIn('role', ['customer', 'user'])->where('is_verified', true)->count();
        $unverifiedCustomers = User::whereIn('role', ['customer', 'user'])->where('is_verified', false)->count();

        $totalProducts = Product::count();
        $totalCategories = Category::count();
        $totalOrders = Order::count();
        $totalRevenue = (float) Order::where('status_pembayaran', 'paid')
            ->orWhere('status', 'completed')
            ->sum('total');

        $latestAdmins = User::where('role', 'admin')->latest()->take(5)->get();
        $latestCustomers = User::whereIn('role', ['customer', 'user'])->latest()->take(5)->get();

        $recentOrders = Order::with(['user'])->latest()->take(5)->get();

        return view('SUPER_ADMIN.dashboard', compact(
            'totalAdmins',
            'totalSuperAdmins',
            'totalCustomers',
            'verifiedCustomers',
            'unverifiedCustomers',
            'totalProducts',
            'totalCategories',
            'totalOrders',
            'totalRevenue',
            'latestAdmins',
            'latestCustomers',
            'recentOrders'
        ));
    }
}
