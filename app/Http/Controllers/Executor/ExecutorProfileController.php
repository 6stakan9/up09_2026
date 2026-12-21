<?php

namespace App\Http\Controllers\Executor;

use App\Http\Controllers\Controller;
use App\Models\Portfolio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ExecutorProfileController extends Controller
{
    public function show()
    {
        $user = auth()->user();
        $user->load(['portfolio', 'services.category', 'services.subcategory', 'primaryCategory', 'reviewsReceived']);
        return view('executor.profile_show', compact('user'));
    }

    public function edit()
    {
        $user = auth()->user();
        $user->load('portfolio');
        return view('executor.profile', compact('user'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $data = $request->validate([
            'fio' => ['required', 'regex:/^[А-Яа-яЁё\s\-]+$/u'],
            'organization_name' => ['nullable', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'regex:/^[0-9]+$/'],
            'email' => ['required', 'email', 'unique:users,email,' . $user->id],
            'description' => ['nullable', 'string'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        if ($request->hasFile('avatar')) {
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $user->update($data);
        $user->name = $data['fio'];
        $user->save();

        return redirect()->route('executor.profile.show')->with('success', 'Профиль обновлён');
    }

    public function submitModeration()
    {
        $user = auth()->user();

        if ($user->moderation_status === 'pending') {
            return back()->with('success', 'Профиль уже на модерации');
        }

        // Проверка, что профиль заполнен хотя бы минимально
        if (!$user->description || !$user->city) {
            return back()->withErrors(['moderation' => 'Заполните описание и город перед отправкой на модерацию']);
        }

        $user->update([
            'moderation_status' => 'pending',
            'moderation_comment' => null,
        ]);

        return back()->with('success', 'Профиль отправлен на модерацию');
    }

    public function addPortfolio(Request $request)
    {
        $request->validate([
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'caption' => ['nullable', 'string', 'max:255'],
        ]);

        $path = $request->file('image')->store('portfolio', 'public');

        Portfolio::create([
            'executor_id' => auth()->id(),
            'image' => $path,
            'caption' => $request->caption,
        ]);

        return back()->with('success', 'Фото добавлено в портфолио');
    }

    public function deletePortfolio(Portfolio $portfolio)
    {
        abort_unless($portfolio->executor_id === auth()->id(), 403);

        Storage::disk('public')->delete($portfolio->image);
        $portfolio->delete();

        return back()->with('success', 'Фото удалено');
    }
}
