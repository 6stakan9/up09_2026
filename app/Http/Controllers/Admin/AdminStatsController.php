<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Review;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AdminStatsController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->query('period', 'all'); // month, 3m, 6m, year, all

        [$from, $to] = match ($period) {
            'month' => [now()->startOfMonth(), now()->endOfMonth()],
            '3m' => [now()->subMonths(3)->startOfDay(), now()->endOfDay()],
            '6m' => [now()->subMonths(6)->startOfDay(), now()->endOfDay()],
            'year' => [now()->startOfYear(), now()->endOfYear()],
            default => [null, null],
        };

        $applyDate = function ($query) use ($from, $to) {
            if ($from && $to) {
                $query->whereBetween('created_at', [$from, $to]);
            }
            return $query;
        };

        $customersCount = User::where('role', 'customer')->count();
        $executorsCount = User::where('role', 'executor')->count();
        $approvedExecutors = User::where('role', 'executor')->where('moderation_status', 'approved')->count();

        $ordersQuery = Order::query();
        $applyDate($ordersQuery);

        $ordersTotal = (clone $ordersQuery)->count();
        $ordersOpen = (clone $ordersQuery)->where('status', 'open')->count();
        $ordersActive = (clone $ordersQuery)->whereIn('status', ['choosing', 'in_progress', 'on_review'])->count();
        $ordersCompleted = (clone $ordersQuery)->where('status', 'completed')->count();
        $ordersCancelled = (clone $ordersQuery)->where('status', 'cancelled')->count();

        $reviewsQuery = Review::where('is_hidden', false);
        $applyDate($reviewsQuery);
        $avgRating = round((float) ($reviewsQuery->avg('rating') ?? 0), 2);

        $popularCategories = Category::withCount([
            'orders as orders_count' => function ($q) use ($from, $to) {
                if ($from && $to) {
                    $q->whereBetween('created_at', [$from, $to]);
                }
            }
        ])->orderByDesc('orders_count')->limit(6)->get();

        // Данные для графика: заявки по статусам
        $statusLabels = ['Открыта', 'Выбор исполнителя', 'В работе', 'На проверке', 'Завершена', 'Отменена'];
        $statusData = [
            (clone $ordersQuery)->where('status', 'open')->count(),
            (clone $ordersQuery)->where('status', 'choosing')->count(),
            (clone $ordersQuery)->where('status', 'in_progress')->count(),
            (clone $ordersQuery)->where('status', 'on_review')->count(),
            (clone $ordersQuery)->where('status', 'completed')->count(),
            (clone $ordersQuery)->where('status', 'cancelled')->count(),
        ];

        // Данные по категориям
        $catLabels = $popularCategories->pluck('name')->toArray();
        $catData = $popularCategories->pluck('orders_count')->toArray();

        return view('admin.stats.index', compact(
            'period',
            'customersCount',
            'executorsCount',
            'approvedExecutors',
            'ordersTotal',
            'ordersOpen',
            'ordersActive',
            'ordersCompleted',
            'ordersCancelled',
            'avgRating',
            'popularCategories',
            'statusLabels',
            'statusData',
            'catLabels',
            'catData'
        ));
    }
}
