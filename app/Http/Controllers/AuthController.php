<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt(['login' => $data['login'], 'password' => $data['password']])) {
            $request->session()->regenerate();
            $u = Auth::user();

            if ($u->is_blocked) {
                Auth::logout();
                return back()->withErrors(['login' => 'Аккаунт заблокирован']);
            }

            return redirect(match ($u->role) {
                'admin' => route('admin.dashboard'),
                'executor' => route('executor.dashboard'),
                default => route('customer.dashboard'),
            });
        }

        return back()->withErrors(['login' => 'Неверный логин или пароль'])->onlyInput('login');
    }

    public function showRegister()
    {
        return view('auth.register', [
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'fio' => ['required', 'regex:/^[А-Яа-яЁё\s\-]+$/u'],
            'login' => ['required', 'unique:users,login', 'regex:/^[A-Za-z0-9\-]+$/'],
            'phone' => ['required', 'regex:/^[0-9]+$/'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'min:6', 'confirmed'],
            'role' => ['required', 'in:customer,executor'],
            'rules' => ['required', 'accepted'],
            'organization_name' => ['nullable', 'string', 'max:255'],
            'city' => ['required_if:role,executor', 'string', 'max:255'],
            'primary_category_id' => ['required_if:role,executor', 'exists:categories,id'],
        ]);

        $user = User::create([
            'name' => $data['fio'],
            'fio' => $data['fio'],
            'login' => $data['login'],
            'phone' => $data['phone'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => $data['role'],
            'organization_name' => $data['organization_name'] ?? null,
            'city' => $data['city'] ?? null,
            'primary_category_id' => $data['primary_category_id'] ?? null,
            'moderation_status' => $data['role'] === 'executor' ? 'pending' : 'approved',
        ]);

        Auth::login($user);

        return redirect()->route('home');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }
}
