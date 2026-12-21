<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;

class AdminOrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['customer', 'category', 'subcategory'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->filled('city')) {
            $query->where('city', 'like', '%' . $request->city . '%');
        }
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('customer_id')) {
            $query->where('customer_id', $request->customer_id);
        }

        $orders = $query->paginate(20)->withQueryString();

        return view('admin.orders.index', [
            'orders' => $orders,
            'categories' => Category::orderBy('name')->get(),
            'customers' => User::where('role', 'customer')->orderBy('fio')->get(),
        ]);
    }

    public function show(Order $order)
    {
        $order->load(['customer', 'category', 'subcategory', 'proposals.executor', 'stages', 'history', 'review']);
        return view('admin.orders.show', compact('order'));
    }

    public function block(Order $order)
    {
        $order->update([
            'is_blocked' => true,
            'block_reason' => request('reason') ?? 'Нарушение правил платформы',
        ]);

        return back()->with('success', 'Заявка заблокирована и скрыта из каталога');
    }

    public function unblock(Order $order)
    {
        $order->update([
            'is_blocked' => false,
            'block_reason' => null,
        ]);

        return back()->with('success', 'Заявка разблокирована');
    }
}
