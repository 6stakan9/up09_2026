<?php

namespace App\Http\Controllers\Executor;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\Order;
use App\Models\OrderStage;
use Illuminate\Http\Request;

class ExecutorStageController extends Controller
{
    public function store(Request $request, Order $order)
    {
        $this->authorizeExecutorOrder($order);

        $proposal = $order->acceptedProposal;
        abort_unless($proposal, 403);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'planned_end' => ['required', 'date'],
            'price' => ['required', 'numeric', 'min:0'],
            'photos.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $sum = $order->stages()->sum('price') + $data['price'];
        if ($sum > $proposal->price) {
            return back()->withErrors(['price' => 'Сумма этапов превышает стоимость предложения']);
        }

        $photos = [];
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $photos[] = $photo->store('stages', 'public');
            }
        }

        OrderStage::create([
            'order_id' => $order->id,
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'planned_end' => $data['planned_end'],
            'price' => $data['price'],
            'status' => 'planned',
            'photos' => $photos,
        ]);

        Notification::create([
            'user_id' => $order->customer_id,
            'type' => 'new_stage',
            'message' => "Создан новый этап «{$data['name']}» по заказу «{$order->title}».",
        ]);

        return back()->with('success', 'Этап создан');
    }

    public function update(Request $request, OrderStage $stage)
    {
        $this->authorizeExecutorOrder($stage->order);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'planned_end' => ['required', 'date'],
            'price' => ['required', 'numeric', 'min:0'],
            'photos.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $proposal = $stage->order->acceptedProposal;
        $otherSum = $stage->order->stages()->where('id', '!=', $stage->id)->sum('price');
        if ($otherSum + $data['price'] > $proposal->price) {
            return back()->withErrors(['price' => 'Сумма этапов превышает стоимость предложения']);
        }

        $photos = $stage->photos ?? [];
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $photos[] = $photo->store('stages', 'public');
            }
        }

        $stage->update([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'planned_end' => $data['planned_end'],
            'price' => $data['price'],
            'photos' => $photos,
        ]);

        Notification::create([
            'user_id' => $stage->order->customer_id,
            'type' => 'stage_updated',
            'message' => "Изменены сроки/стоимость этапа «{$stage->name}».",
        ]);

        return back()->with('success', 'Этап обновлён');
    }

    public function destroy(OrderStage $stage)
    {
        $this->authorizeExecutorOrder($stage->order);
        $stage->delete();
        return back()->with('success', 'Этап удалён');
    }

    public function start(OrderStage $stage)
    {
        $this->authorizeExecutorOrder($stage->order);
        $stage->update(['status' => 'in_progress']);
        return back()->with('success', 'Этап взят в работу');
    }

    public function submit(OrderStage $stage)
    {
        $this->authorizeExecutorOrder($stage->order);

        if (!in_array($stage->status, ['in_progress', 'rework', 'planned'])) {
            return back()->withErrors(['stage' => 'Нельзя отправить этап на проверку из текущего статуса']);
        }

        $stage->update(['status' => 'on_review']);

        Notification::create([
            'user_id' => $stage->order->customer_id,
            'type' => 'stage_on_review',
            'message' => "Этап «{$stage->name}» отправлен на проверку.",
        ]);

        return back()->with('success', 'Этап отправлен на проверку');
    }

    protected function authorizeExecutorOrder(Order $order): void
    {
        $user = auth()->user();
        $proposal = $order->proposals()
            ->where('executor_id', $user->id)
            ->where('status', 'accepted')
            ->first();

        abort_unless($proposal, 403);
    }
}
