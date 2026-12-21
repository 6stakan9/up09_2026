<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\Order;

class CustomerDashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $orders = Order::where('customer_id', $user->id)
            ->with(['category', 'subcategory'])
            ->latest()
            ->limit(10)
            ->get();

        $stats = [
            'total' => Order::where('customer_id', $user->id)->count(),
            'open' => Order::where('customer_id', $user->id)->where('status', 'open')->count(),
            'in_progress' => Order::where('customer_id', $user->id)->where('status', 'in_progress')->count(),
            'completed' => Order::where('customer_id', $user->id)->where('status', 'completed')->count(),
        ];

        $unread = Notification::where('user_id', $user->id)->where('is_read', false)->count();

        return view('customer.dashboard', compact('orders', 'stats', 'unread'));
    }
}
