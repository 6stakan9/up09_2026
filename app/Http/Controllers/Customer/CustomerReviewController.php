<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\Order;
use App\Models\Review;
use Illuminate\Http\Request;

class CustomerReviewController extends Controller
{
    public function store(Request $request, Order $order)
    {
        abort_unless($order->customer_id === auth()->id(), 403);
        abort_unless($order->status === 'completed', 403, 'Отзыв можно оставить только после завершения заказа');
        abort_if($order->review()->exists(), 403, 'Отзыв уже оставлен');

        $data = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['required', 'string'],
        ]);

        $executorId = $order->acceptedProposal?->executor_id;

        abort_unless($executorId, 403);

        $review = Review::create([
            'order_id' => $order->id,
            'customer_id' => auth()->id(),
            'executor_id' => $executorId,
            'rating' => $data['rating'],
            'comment' => $data['comment'],
        ]);

        Notification::create([
            'user_id' => $executorId,
            'type' => 'new_review',
            'message' => "Получен новый отзыв по заказу «{$order->title}»: оценка {$review->rating}.",
        ]);

        return back()->with('success', 'Отзыв добавлен');
    }
}
