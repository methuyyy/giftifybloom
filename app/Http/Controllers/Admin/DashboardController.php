<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\ScopesToStore;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\View;

class DashboardController extends Controller
{
    use ScopesToStore;

    public function index()
    {
        $storeId = $this->currentStoreId();

        // ── Statistik inti (data nyata) ──
        $totalOrders = Order::forStore($storeId)->count();
        $totalRevenue = Payment::where('status', 'sukses')
            ->whereHas('order', fn (Builder $q) => $q->forStore($storeId))
            ->sum('jumlah');
        $totalProducts = $this->scopeToStore(Product::query())->count();
        $totalCustomers = User::whereNotIn('role', ['admin', 'super_admin'])
            ->when($storeId !== null, fn (Builder $q) => $q->whereHas('orders', fn (Builder $o) => $o->forStore($storeId)))
            ->count();

        // ── Distribusi status pesanan ──
        $statusCounts = Order::forStore($storeId)
            ->selectRaw('status, COUNT(*) as jumlah')
            ->groupBy('status')
            ->pluck('jumlah', 'status');

        $orderStatus = collect([
            ['key' => 'pending',    'label' => 'Menunggu',  'color' => '#facc15'],
            ['key' => 'processing', 'label' => 'Diproses',   'color' => '#60a5fa'],
            ['key' => 'shipping',   'label' => 'Dikirim',    'color' => '#f9a8d4'],
            ['key' => 'completed',  'label' => 'Selesai',    'color' => '#34d399'],
            ['key' => 'cancelled',  'label' => 'Dibatalkan', 'color' => '#f87171'],
        ])->map(function (array $s) use ($statusCounts): array {
            $s['count'] = $statusCounts[$s['key']] ?? 0;

            return $s;
        });
        $totalStatusOrders = $orderStatus->sum('count');

        // ── Penjualan per bulan (tahun ini, selain dibatalkan) ──
        $monthly = array_fill(1, 12, 0);
        Order::forStore($storeId)
            ->selectRaw('MONTH(created_at) as m, SUM(total) as total')
            ->whereYear('created_at', now()->year)
            ->whereNotIn('status', ['cancelled', 'pending'])
            ->groupBy('m')
            ->pluck('total', 'm')
            ->each(function ($total, $m) use (&$monthly): void {
                $monthly[$m] = (int) $total;
            });

        // ── Produk terlaris (berdasarkan qty terjual) ──
        $bestSelling = OrderItem::with('product.images')
            ->selectRaw('product_id, nama_produk, SUM(qty) as sold')
            ->whereNotNull('product_id')
            ->when($storeId !== null, fn (Builder $q) => $q->whereHas('product', fn (Builder $p) => $p->where('store_id', $storeId)))
            ->groupBy('product_id', 'nama_produk')
            ->orderByDesc('sold')
            ->take(4)
            ->get();

        // ── Pelanggan terbaik (paling banyak belanja) ──
        $topCustomers = Order::forStore($storeId)
            ->with('user')
            ->selectRaw('user_id, COUNT(*) as orders, SUM(total) as spent')
            ->whereNotNull('user_id')
            ->groupBy('user_id')
            ->orderByDesc('spent')
            ->take(5)
            ->get();

        // ── Pesanan terbaru ──
        $recentOrders = Order::forStore($storeId)
            ->with(['user', 'items'])
            ->latest()
            ->take(6)
            ->get();

        // ── Produk stok rendah (stok <= 5) ──
        $lowStockProducts = $this->scopeToStore(Product::query())
            ->where('stok', '<=', 5)
            ->where('stok', '>', 0)
            ->orderBy('stok')
            ->take(10)
            ->get();

        $outOfStockCount = $this->scopeToStore(Product::query())->where('stok', 0)->count();

        return view('admin.dashboard', compact(
            'totalOrders',
            'totalRevenue',
            'totalProducts',
            'totalCustomers',
            'orderStatus',
            'totalStatusOrders',
            'monthly',
            'bestSelling',
            'topCustomers',
            'recentOrders',
            'lowStockProducts',
            'outOfStockCount',
        ));
    }

    public function products()
    {
        return view('admin.products.index');
    }

    public function orders()
    {
        return view('admin.orders.index');
    }

    public function users()
    {
        $users = User::orderBy('created_at', 'desc')->get();

        return view('admin.users.index', compact('users'));
    }

    public function categories()
    {
        return view('admin.categories.index');
    }

    public function reports()
    {
        return view('admin.reports.index');
    }

    public function settings()
    {
        return view('admin.settings.index');
    }

    public function reviews(): View
    {
        $reviews = $this->scopeToStore(Review::with(['product', 'user', 'order']))->latest()->paginate(20);
        $featuredCount = $this->scopeToStore(Review::query())->where('is_featured', true)->count();

        return view('admin.reviews.index', compact('reviews', 'featuredCount'));
    }

    public function promotions(): View
    {
        $promotions = $this->scopeToStore(Promotion::query())->latest()->get();

        return view('admin.promotions.index', compact('promotions'));
    }

    public function messages()
    {
        return view('admin.messages.index');
    }

    public function payments()
    {
        return view('admin.payments.index');
    }

    public function delivery()
    {
        return view('admin.delivery.index');
    }
}
