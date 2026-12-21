<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\Proposal;
use Illuminate\Support\Facades\DB;

class CustomerProposalController extends Controller
{
    public function accept(Order $order, Proposal $proposal)
    {
        abort_unless($order->customer_id === auth()->id(), 403);
        abort_unless($proposal->order_id === $order->id, 404);
        abort_unless($order->status === 'open' || $order->status === 'choosing', 403);

        DB::transaction(function () use ($order, $proposal) {
            $order = Order::lockForUpdate()->find($order->id);

            $proposal->update(['status' => 'accepted']);

            $order->proposals()
                ->where('id', '!=', $proposal->id)
                ->where('status', 'pending')
                ->update(['status' => 'rejected']);

            $order->update(['status' => 'in_progress']);

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'status' => 'in_progress',
                'comment' => "Принято предложение исполнителя #{$proposal->executor_id}",
            ]);

            // Уведомление выбранному
            Notification::create([
                'user_id' => $proposal->executor_id,
                'type' => 'proposal_accepted',
                'message' => "Ваше предложение по заявке «{$order->title}» принято.",
            ]);

            // Уведомления отклонённым
            $rejected = $order->proposals()
                ->where('id', '!=', $proposal->id)
                ->where('status', 'rejected')
                ->get();

            foreach ($rejected as $rej) {
                Notification::create([
                    'user_id' => $rej->executor_id,
                    'type' => 'proposal_rejected',
                    'message' => "Ваше предложение по заявке «{$order->title}» отклонено.",
                ]);
            }
        });

        return back()->with('success', 'Исполнитель выбран, заказ в работе');
    }

    public function reject(Order $order, Proposal $proposal)
    {
        abort_unless($order->customer_id === auth()->id(), 403);
        abort_unless($proposal->order_id === $order->id, 404);
        abort_unless($proposal->status === 'pending', 403);

        $proposal->update(['status' => 'rejected']);

        Notification::create([
            'user_id' => $proposal->executor_id,
            'type' => 'proposal_rejected',
            'message' => "Ваше предложение по заявке «{$order->title}» отклонено.",
        ]);

        if ($order->status === 'open') {
            $order->update(['status' => 'choosing']);
            OrderStatusHistory::create([
                'order_id' => $order->id,
                'status' => 'choosing',
                'comment' => 'Заказчик рассматривает предложения',
            ]);
        }

        return back()->with('success', 'Предложение отклонено');
    }
}
