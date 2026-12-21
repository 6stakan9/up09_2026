<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\User;

class HomeController extends Controller
{
    public function index()
    {
        $popularCategories = Category::withCount([
            'orders as completed_count' => fn($q) => $q->where('status', 'completed')
        ])->orderByDesc('completed_count')->limit(4)->get();

        $popularExecutors = User::where('role', 'executor')
            ->where('moderation_status', 'approved')
            ->withCount([
                'reviewsReceived as positive_reviews_count' => fn($q) => $q->where('is_hidden', false)->where('rating', '>=', 4),
            ])
            ->get()
            ->sortByDesc(function ($u) {
                return [
                    $u->averageRating(),
                    $u->positive_reviews_count,
                    $u->completedOrdersCount(),
                ];
            })
            ->take(4);

        $latestOrders = Order::where('status', 'open')
            ->latest()
            ->limit(6)
            ->get();

        $categories = Category::orderBy('name')->get();

        return view('home', compact('popularCategories', 'popularExecutors', 'latestOrders', 'categories'));
    }
}
