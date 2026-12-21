<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminUserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', '!=', 'admin')->latest();

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($w) use ($q) {
                $w->where('fio', 'like', "%$q%")
                    ->orWhere('login', 'like', "%$q%")
                    ->orWhere('email', 'like', "%$q%");
            });
        }
        if ($request->filled('blocked')) {
            $query->where('is_blocked', $request->blocked === '1');
        }

        $users = $query->paginate(20)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function show(User $user)
    {
        abort_if($user->isAdmin(), 404);

        $activeOrders = Order::where(function ($q) use ($user) {
            if ($user->isCustomer()) {
                $q->where('customer_id', $user->id);
            } else {
                $q->whereHas('proposals', fn($p) => $p->where('executor_id', $user->id)->where('status', 'accepted'));
            }
        })
            ->whereNotIn('status', ['completed', 'cancelled'])
            ->with(['category', 'subcategory'])
            ->latest()
            ->get();

        return view('admin.users.show', compact('user', 'activeOrders'));
    }

    public function edit(User $user)
    {
        abort_if($user->isAdmin(), 404);
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        abort_if($user->isAdmin(), 404);

        $data = $request->validate([
            'fio' => ['required', 'regex:/^[А-Яа-яЁё\s\-]+$/u'],
            'phone' => ['required', 'regex:/^[0-9]+$/'],
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($user->id)],
            'city' => ['nullable', 'string', 'max:255'],
            'organization_name' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'password' => ['nullable', 'min:6'],
        ]);

        $user->fio = $data['fio'];
        $user->name = $data['fio'];
        $user->phone = $data['phone'];
        $user->email = $data['email'];
        $user->city = $data['city'] ?? $user->city;
        $user->organization_name = $data['organization_name'] ?? $user->organization_name;
        $user->description = $data['description'] ?? $user->description;

        if (!empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }

        $user->save();

        return redirect()->route('admin.users.show', $user)->with('success', 'Данные пользователя обновлены');
    }

    public function block(User $user)
    {
        abort_if($user->isAdmin(), 403);

        $user->update(['is_blocked' => true]);

        Notification::create([
            'user_id' => $user->id,
            'type' => 'user_blocked',
            'message' => 'Ваш аккаунт заблокирован администратором.',
        ]);

        return back()->with('success', 'Пользователь заблокирован');
    }

    public function unblock(User $user)
    {
        abort_if($user->isAdmin(), 403);

        $user->update(['is_blocked' => false]);

        Notification::create([
            'user_id' => $user->id,
            'type' => 'user_unblocked',
            'message' => 'Ваш аккаунт разблокирован.',
        ]);

        return back()->with('success', 'Пользователь разблокирован');
    }
}
