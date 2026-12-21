<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\Request;

class AdminReviewController extends Controller
{
    public function index(Request $request)
    {
        $query = Review::with(['customer', 'executor', 'order'])->latest();

        if ($request->filled('rating')) {
            $query->where('rating', $request->rating);
        }
        if ($request->filled('executor_id')) {
            $query->where('executor_id', $request->executor_id);
        }
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('hidden')) {
            $query->where('is_hidden', $request->hidden === '1');
        }

        $reviews = $query->paginate(20)->withQueryString();
        $executors = User::where('role', 'executor')->orderBy('fio')->get();

        return view('admin.reviews.index', compact('reviews', 'executors'));
    }

    public function toggle(Request $request, Review $review)
    {
        if (!$review->is_hidden) {
            $data = $request->validate(['reason' => ['required', 'string']]);
            $review->update([
                'is_hidden' => true,
                'hide_reason' => $data['reason'],
            ]);
            return back()->with('success', 'Отзыв скрыт. Причина: ' . $data['reason']);
        }

        $review->update([
            'is_hidden' => false,
            'hide_reason' => null,
        ]);

        return back()->with('success', 'Отзыв восстановлен');
    }
}
