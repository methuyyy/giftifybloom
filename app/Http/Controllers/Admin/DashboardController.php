<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard');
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

    public function reviews()    { return view('admin.reviews.index'); }
    public function promotions() { return view('admin.promotions.index'); }
    public function messages()   { return view('admin.messages.index'); }
    public function payments()   { return view('admin.payments.index'); }
    public function delivery()   { return view('admin.delivery.index'); }
}
