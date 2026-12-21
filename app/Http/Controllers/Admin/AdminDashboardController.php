<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appeal;
use App\Models\Order;
use App\Models\Review;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'users' => User::where('role', '!=', 'admin')->count(),
            'executors_pending' => User::where('role', 'executor')->where('moderation_status', 'pending')->count(),
            'orders_total' => Order::count(),
            'orders_completed' => Order::where('status', 'completed')->count(),
            'appeals_open' => Appeal::where('status', 'open')->count(),
            'reviews_total' => Review::count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
