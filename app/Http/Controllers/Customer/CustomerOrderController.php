<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Notification;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\Subcategory;
use App\Models\Appeal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CustomerOrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::where('customer_id', auth()->id())
            ->with(['category', 'subcategory'])
            ->withCount('proposals');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->latest()->paginate(10)->withQueryString();

        $statuses = [
            'open' => 'Открыта',
            'choosing' => 'Выбор исполнителя',
            'in_progress' => 'В работе',
            'on_review' => 'На проверке',
            'completed' => 'Завершена',
            'cancelled' => 'Отменена',
        ];

        return view('customer.orders.index', compact('orders', 'statuses'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $subcategories = Subcategory::orderBy('name')->get();

        return view('customer.orders.create', compact('categories', 'subcategories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'subcategory_id' => ['required', 'exists:subcategories,id'],
            'description' => ['required', 'string'],
            'city' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'budget_min' => ['required', 'numeric', 'min:0'],
            'budget_max' => ['required', 'numeric', 'gte:budget_min'],
            'photos.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $photos = [];
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $photos[] = $photo->store('orders', 'public');
            }
        }

        $order = Order::create([
            'customer_id' => auth()->id(),
            'category_id' => $data['category_id'],
            'subcategory_id' => $data['subcategory_id'],
            'title' => $data['title'],
            'description' => $data['description'],
            'city' => $data['city'],
            'address' => $data['address'],
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'],
            'budget_min' => $data['budget_min'],
            'budget_max' => $data['budget_max'],
            'status' => 'open',
            'photos' => $photos,
        ]);

        OrderStatusHistory::create([
            'order_id' => $order->id,
            'status' => 'open',
            'comment' => 'Заявка создана',
        ]);

        return redirect()->route('customer.orders.show', $order)->with('success', 'Заявка создана');
    }

    public function show(Order $order)
    {
        $this->authorizeCustomer($order);

        $order->load([
            'category',
            'subcategory',
            'proposals.executor',
            'stages',
            'history',
            'review',
            'acceptedProposal.executor',
        ]);

        return view('customer.orders.show', compact('order'));
    }

    public function edit(Order $order)
    {
        $this->authorizeCustomer($order);
        abort_unless(in_array($order->status, ['open', 'choosing']), 403, 'Редактировать можно только до принятия предложения');

        $categories = Category::orderBy('name')->get();
        $subcategories = Subcategory::orderBy('name')->get();

        return view('customer.orders.edit', compact('order', 'categories', 'subcategories'));
    }

    public function update(Request $request, Order $order)
    {
        $this->authorizeCustomer($order);
        abort_unless(in_array($order->status, ['open', 'choosing']), 403);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'subcategory_id' => ['required', 'exists:subcategories,id'],
            'description' => ['required', 'string'],
            'city' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'budget_min' => ['required', 'numeric', 'min:0'],
            'budget_max' => ['required', 'numeric', 'gte:budget_min'],
            'photos.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $photos = $order->photos ?? [];
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $photos[] = $photo->store('orders', 'public');
            }
        }

        $order->update([
            'category_id' => $data['category_id'],
            'subcategory_id' => $data['subcategory_id'],
            'title' => $data['title'],
            'description' => $data['description'],
            'city' => $data['city'],
            'address' => $data['address'],
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'],
            'budget_min' => $data['budget_min'],
            'budget_max' => $data['budget_max'],
            'photos' => $photos,
        ]);

        return redirect()->route('customer.orders.show', $order)->with('success', 'Заявка обновлена');
    }

    public function destroy(Order $order)
    {
        $this->authorizeCustomer($order);
        // по ТЗ удаление явно не требуется, но можно реализовать отмену
        return back()->with('success', 'Удаление не предусмотрено');
    }

    public function confirmComplete(Order $order)
    {
        $this->authorizeCustomer($order);
        abort_unless($order->status === 'on_review', 403);

        $order->update(['status' => 'completed']);

        OrderStatusHistory::create([
            'order_id' => $order->id,
            'status' => 'completed',
            'comment' => 'Заказ подтверждён заказчиком',
        ]);

        if ($order->acceptedProposal) {
            Notification::create([
                'user_id' => $order->acceptedProposal->executor_id,
                'type' => 'order_completed',
                'message' => "Заказ «{$order->title}» подтверждён заказчиком.",
            ]);
        }

        return back()->with('success', 'Заказ завершён');
    }

    public function sendToRework(Request $request, Order $order)
    {
        $this->authorizeCustomer($order);
        abort_unless($order->status === 'on_review', 403);

        $data = $request->validate([
            'reason' => ['required', 'string'],
        ]);

        $order->update(['status' => 'in_progress']);

        OrderStatusHistory::create([
            'order_id' => $order->id,
            'status' => 'in_progress',
            'comment' => 'Возврат на доработку: ' . $data['reason'],
        ]);

        if ($order->acceptedProposal) {
            Notification::create([
                'user_id' => $order->acceptedProposal->executor_id,
                'type' => 'order_rework',
                'message' => "Заказ «{$order->title}» возвращён на доработку. Причина: {$data['reason']}",
            ]);
        }

        return back()->with('success', 'Заказ возвращён на доработку');
    }

    public function cancel(Order $order)
    {
        $this->authorizeCustomer($order);
        abort_unless(in_array($order->status, ['open', 'choosing']), 403, 'Отменить можно только до принятия предложения');

        $order->update(['status' => 'cancelled']);

        OrderStatusHistory::create([
            'order_id' => $order->id,
            'status' => 'cancelled',
            'comment' => 'Заявка отменена заказчиком',
        ]);

        return redirect()->route('customer.orders.index')->with('success', 'Заявка отменена');
    }

    public function cancelViaAppeal(Request $request, Order $order)
    {
        $this->authorizeCustomer($order);
        abort_unless(in_array($order->status, ['in_progress', 'choosing']), 403);

        $data = $request->validate([
            'reason' => ['required', 'string'],
        ]);

        Appeal::create([
            'user_id' => auth()->id(),
            'order_id' => $order->id,
            'subject' => "Отмена заказа #{$order->id}: {$order->title}",
            'message' => "Заказчик запросил отмену заказа в статусе «{$order->status}».\n\nПричина: {$data['reason']}",
            'status' => 'open',
        ]);

        Notification::create([
            'user_id' => $order->acceptedProposal?->executor_id ?? $order->customer_id,
            'type' => 'cancel_request',
            'message' => "По заказу «{$order->title}» создано обращение на отмену.",
        ]);

        return back()->with('success', 'Обращение на отмену создано. Администратор рассмотрит его.');
    }

    protected function authorizeCustomer(Order $order): void
    {
        abort_unless($order->customer_id === auth()->id(), 403);
    }
}
