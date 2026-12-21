<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\Order;
use App\Models\OrderStage;

class CustomerStageController extends Controller
{
    public function approve(Order $order, OrderStage $stage)
    {
        abort_unless($order->customer_id === auth()->id(), 403);
        abort_unless($stage->order_id === $order->id, 404);
        abort_unless($stage->status === 'on_review', 403);

        $stage->update([
            'status' => 'done',
            'actual_end' => now()->toDateString(),
        ]);

        Notification::create([
            'user_id' => $order->acceptedProposal->executor_id,
            'type' => 'stage_approved',
            'message' => "Этап «{$stage->name}» по заказу «{$order->title}» подтверждён.",
        ]);

        return back()->with('success', 'Этап подтверждён');
    }

    public function rework(Order $order, OrderStage $stage)
    {
        abort_unless($order->customer_id === auth()->id(), 403);
        abort_unless($stage->order_id === $order->id, 404);
        abort_unless($stage->status === 'on_review', 403);

        $data = request()->validate([
            'reason' => ['required', 'string'],
        ]);

        $stage->update([
            'status' => 'rework',
            'rework_reason' => $data['reason'],
        ]);

        Notification::create([
            'user_id' => $order->acceptedProposal->executor_id,
            'type' => 'stage_rework',
            'message' => "Этап «{$stage->name}» возвращён на доработку. Причина: {$data['reason']}",
        ]);

        return back()->with('success', 'Этап возвращён на доработку');
    }
}
