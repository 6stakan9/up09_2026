<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appeal;
use App\Models\AppealMessage;
use App\Models\Notification;
use Illuminate\Http\Request;

class AdminAppealController extends Controller
{
    public function index(Request $request)
    {
        $query = Appeal::with('user')->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $appeals = $query->paginate(20)->withQueryString();

        return view('admin.appeals.index', compact('appeals'));
    }

    public function show(Appeal $appeal)
    {
        $appeal->load(['user', 'order', 'messages.user']);
        return view('admin.appeals.show', compact('appeal'));
    }

    public function reply(Request $request, Appeal $appeal)
    {
        $data = $request->validate([
            'message' => ['required', 'string'],
            'status' => ['required', 'in:new,in_progress,waiting_user,resolved,closed,open'],
        ]);

        // Пишем сообщение админа в переписку
        AppealMessage::create([
            'appeal_id' => $appeal->id,
            'user_id' => auth()->id(),
            'message' => $data['message'],
        ]);

        // Совместимость со старым полем admin_reply
        $appeal->update([
            'admin_reply' => $data['message'],
            'status' => $data['status'],
        ]);

        Notification::create([
            'user_id' => $appeal->user_id,
            'type' => 'appeal_reply',
            'message' => "Ответ по обращению «{$appeal->subject}»: " . \Illuminate\Support\Str::limit($data['message'], 120),
        ]);

        return back()->with('success', 'Ответ отправлен');
    }
}
