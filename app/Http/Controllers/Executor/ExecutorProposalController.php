<?php

namespace App\Http\Controllers\Executor;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\Proposal;
use Illuminate\Http\Request;

class ExecutorProposalController extends Controller
{
    public function store(Request $request, Order $order)
    {
        $user = auth()->user();
        abort_unless($user->moderation_status === 'approved', 403, 'Профиль не прошёл модерацию');
        abort_unless($order->status === 'open', 403, 'Заявка уже не открыта');
        abort_unless($order->status === 'open' && !$order->is_blocked, 403, 'Заявка уже не открыта');

        // Проверка: категория/подкатегория соответствует услугам исполнителя
        $hasMatchingService = $user->services()
            ->where('category_id', $order->category_id)
            ->where('subcategory_id', $order->subcategory_id)
            ->exists();

        if (!$hasMatchingService) {
            return back()->withErrors(['proposal' => 'У вас нет услуги в этой категории/подкатегории']);
        }

        // Проверка: одно активное предложение
        $existingActive = Proposal::where('order_id', $order->id)
            ->where('executor_id', $user->id)
            ->whereIn('status', ['pending'])
            ->exists();

        if ($existingActive) {
            return back()->withErrors(['proposal' => 'У вас уже есть активное предложение по этой заявке']);
        }

        $data = $request->validate([
            'price' => ['required', 'numeric', 'min:0'],
            'deadline' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'comment' => ['nullable', 'string'],
        ]);

        $proposal = Proposal::create([
            'order_id' => $order->id,
            'executor_id' => $user->id,
            'price' => $data['price'],
            'deadline' => $data['deadline'],
            'description' => $data['description'],
            'comment' => $data['comment'] ?? null,
            'status' => 'pending',
        ]);

        Notification::create([
            'user_id' => $order->customer_id,
            'type' => 'new_proposal',
            'message' => "Новое предложение по заявке «{$order->title}» от {$user->fio}.",
        ]);

        if ($order->status === 'open') {
            $order->update(['status' => 'choosing']);
            OrderStatusHistory::create([
                'order_id' => $order->id,
                'status' => 'choosing',
                'comment' => 'Поступило предложение от исполнителя',
            ]);
        }

        return back()->with('success', 'Предложение отправлено');
    }

    public function edit(Proposal $proposal)
    {
        abort_unless($proposal->executor_id === auth()->id(), 403);
        abort_unless($proposal->status === 'pending', 403);

        return view('executor.proposals.edit', compact('proposal'));
    }

    public function update(Request $request, Proposal $proposal)
    {
        abort_unless($proposal->executor_id === auth()->id(), 403);
        abort_unless($proposal->status === 'pending', 403);

        $data = $request->validate([
            'price' => ['required', 'numeric', 'min:0'],
            'deadline' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'comment' => ['nullable', 'string'],
        ]);

        $proposal->update($data);

        return redirect()->route('executor.orders.show_available', $proposal->order_id)
            ->with('success', 'Предложение обновлено');
    }

    public function withdraw(Proposal $proposal)
    {
        abort_unless($proposal->executor_id === auth()->id(), 403);
        abort_unless($proposal->status === 'pending', 403);

        $proposal->update(['status' => 'withdrawn']);

        return back()->with('success', 'Предложение отозвано');
    }
}
