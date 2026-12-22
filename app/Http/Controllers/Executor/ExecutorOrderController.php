<?php

namespace App\Http\Controllers\Executor;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Notification;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\Subcategory;
use Illuminate\Http\Request;

class ExecutorOrderController extends Controller
{
    public function available(Request $request)
    {
        $user = auth()->user();
        abort_unless($user->moderation_status === 'approved', 403, 'Профиль не прошёл модерацию');

        $query = Order::openForProposals()
            ->with(['customer', 'category', 'subcategory'])
            ->latest();

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->filled('subcategory_id')) {
            $query->where('subcategory_id', $request->subcategory_id);
        }
        if ($request->filled('city')) {
            $query->where('city', 'like', '%' . $request->city . '%');
        }
        if ($request->filled('budget_min')) {
            $query->where('budget_min', '>=', $request->budget_min);
        }
        if ($request->filled('budget_max')) {
            $query->where('budget_max', '<=', $request->budget_max);
        }
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        $orders = $query->paginate(10)->withQueryString();

        return view('executor.orders.available', [
            'orders' => $orders,
            'categories' => Category::active()->orderBy('name')->get(),
            'subcategories' => Subcategory::active()->orderBy('name')->get(),
        ]);
    }

    public function showAvailable(Order $order)
    {
        $user = auth()->user();
        abort_unless($user->moderation_status === 'approved', 403);
        abort_unless($order->status === 'open' && !$order->is_blocked, 403);

        $order->load(['customer', 'category', 'subcategory', 'proposals']);

        return view('executor.orders.show_available', compact('order'));
    }

    public function myOrders()
    {
        $user = auth()->user();

        $orders = Order::whereHas('proposals', function ($q) use ($user) {
            $q->where('executor_id', $user->id)->where('status', 'accepted');
        })->with(['category', 'subcategory', 'customer'])->latest()->paginate(10);

        return view('executor.orders.my', compact('orders'));
    }

    public function showMy(Order $order)
    {
        $user = auth()->user();

        $proposal = $order->proposals()
            ->where('executor_id', $user->id)
            ->where('status', 'accepted')
            ->first();

        abort_unless($proposal, 403);

        $order->load(['category', 'subcategory', 'customer', 'stages']);

        return view('executor.orders.show_my', compact('order', 'proposal'));
    }

    public function submitForReview(Order $order)
    {
        $user = auth()->user();

        $proposal = $order->proposals()
            ->where('executor_id', $user->id)
            ->where('status', 'accepted')
            ->first();

        abort_unless($proposal, 403);

        // Проверка: минимум 1 этап, все этапы done
        $stages = $order->stages;
        if ($stages->count() < 1) {
            return back()->withErrors(['stages' => 'Нужно создать хотя бы один этап']);
        }
        if ($stages->where('status', '!=', 'done')->count() > 0) {
            return back()->withErrors(['stages' => 'Все этапы должны быть выполнены']);
        }

        $order->update(['status' => 'on_review']);

        OrderStatusHistory::create([
            'order_id' => $order->id,
            'status' => 'on_review',
            'comment' => 'Исполнитель отправил заказ на проверку',
        ]);

        Notification::create([
            'user_id' => $order->customer_id,
            'type' => 'order_on_review',
            'message' => "Заказ «{$order->title}» отправлен на проверку.",
        ]);

        return back()->with('success', 'Заказ отправлен на проверку');
    }
}
