<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Appeal;
use App\Models\Order;
use Illuminate\Http\Request;

class CustomerAppealController extends Controller
{
    public function index()
    {
        $appeals = Appeal::where('user_id', auth()->id())
            ->latest()
            ->paginate(15);

        return view('customer.appeals.index', compact('appeals'));
    }

    public function create(Request $request)
    {
        $orderId = $request->query('order_id');
        $order = $orderId ? Order::where('customer_id', auth()->id())->find($orderId) : null;

        return view('customer.appeals.create', compact('order'));
    }

    public function show(Appeal $appeal)
    {
        abort_unless($appeal->user_id === auth()->id(), 403);
        $appeal->load(['messages.user']);
        return view('customer.appeals.show', compact('appeal'));
    }

    public function sendMessage(Request $request, Appeal $appeal)
    {
        abort_unless($appeal->user_id === auth()->id(), 403);
        abort_if(in_array($appeal->status, ['closed', 'resolved']), 403, 'Обращение закрыто');

        $data = $request->validate(['message' => ['required', 'string']]);

        AppealMessage::create([
            'appeal_id' => $appeal->id,
            'user_id' => auth()->id(),
            'message' => $data['message'],
        ]);

        $appeal->update(['status' => 'in_progress']);

        return back()->with('success', 'Сообщение отправлено');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string'],
            'order_id' => ['nullable', 'exists:orders,id'],
        ]);

        if (!empty($data['order_id'])) {
            $order = Order::find($data['order_id']);
            abort_unless($order && $order->customer_id === auth()->id(), 403);
        }

        Appeal::create([
            'user_id' => auth()->id(),
            'order_id' => $data['order_id'] ?? null,
            'subject' => $data['subject'],
            'message' => $data['message'],
            'status' => 'open',
        ]);

        return redirect()->route('customer.appeals.index')->with('success', 'Обращение создано');
    }
}
