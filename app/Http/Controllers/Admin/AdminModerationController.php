<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;

class AdminModerationController extends Controller
{
    public function index()
    {
        $pending = User::where('role', 'executor')->where('moderation_status', 'pending')->latest()->get();
        $approved = User::where('role', 'executor')->where('moderation_status', 'approved')->latest()->get();
        $rejected = User::where('role', 'executor')->where('moderation_status', 'rejected')->latest()->get();
        $suspended = User::where('role', 'executor')->where('moderation_status', 'suspended')->latest()->get();

        return view('admin.moderation.index', compact('pending', 'approved', 'rejected', 'suspended'));
    }

    public function approve(User $executor)
    {
        abort_unless($executor->role === 'executor', 404);

        $executor->update([
            'moderation_status' => 'approved',
            'moderation_comment' => null,
        ]);

        Notification::create([
            'user_id' => $executor->id,
            'type' => 'moderation_approved',
            'message' => 'Ваш профиль прошёл модерацию. Теперь вы можете отправлять предложения.',
        ]);

        return back()->with('success', 'Исполнитель одобрен');
    }

    public function reject(Request $request, User $executor)
    {
        abort_unless($executor->role === 'executor', 404);

        $data = $request->validate([
            'comment' => ['required', 'string'],
        ]);

        $executor->update([
            'moderation_status' => 'rejected',
            'moderation_comment' => $data['comment'],
        ]);

        Notification::create([
            'user_id' => $executor->id,
            'type' => 'moderation_rejected',
            'message' => 'Профиль отклонён. Причина: ' . $data['comment'],
        ]);

        return back()->with('success', 'Профиль отклонён');
    }

    public function suspend(User $executor)
    {
        abort_unless($executor->role === 'executor', 404);

        $executor->update(['moderation_status' => 'suspended']);

        Notification::create([
            'user_id' => $executor->id,
            'type' => 'moderation_suspended',
            'message' => 'Деятельность вашего профиля приостановлена администратором.',
        ]);

        return back()->with('success', 'Исполнитель приостановлен');
    }

    public function resume(User $executor)
    {
        abort_unless($executor->role === 'executor', 404);

        $executor->update([
            'moderation_status' => 'approved',
            'moderation_comment' => null,
        ]);

        Notification::create([
            'user_id' => $executor->id,
            'type' => 'moderation_resumed',
            'message' => 'Деятельность вашего профиля возобновлена.',
        ]);

        return back()->with('success', 'Исполнитель возобновлён');
    }
}
