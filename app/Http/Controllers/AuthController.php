<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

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
            'categories' => Category::active()->orderBy('name')->get(),
        ]);
    }

    public function register(Request $request)
    {
        // Нормализуем телефон: убираем всё кроме цифр, 7 в начале -> 8
        $rawPhone = $request->input('phone_digits') ?: $request->input('phone');
        $digits = preg_replace('/\D+/', '', (string) $rawPhone);

        if (str_starts_with($digits, '7')) {
            $digits = '8' . substr($digits, 1);
        }

        $request->merge(['phone' => $digits]);

        $data = $request->validate([
            'fio' => ['required', 'regex:/^[А-Яа-яЁё\s\-]+$/u'],
            'login' => ['required', 'unique:users,login', 'regex:/^[A-Za-z0-9\-]+$/'],
            'phone' => ['required', 'regex:/^[0-9]+$/', 'min:10', 'max:15'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'min:6', 'confirmed'],
            'role' => ['required', 'in:customer,executor'],
            'rules' => ['required', 'accepted'],
            'city' => ['required', 'string', 'max:255'],
            'organization_name' => ['nullable', 'string', 'max:255'],
            'primary_category_id' => [
                'nullable',
                'required_if:role,executor',
                Rule::exists('categories', 'id')->where(fn ($q) => $q->where('is_active', true)),
            ],
        ], [
            'fio.required' => 'Введите ФИО.',
            'fio.regex' => 'ФИО может содержать только кириллицу, пробел и тире.',
            'login.required' => 'Введите логин.',
            'login.unique' => 'Такой логин уже занят.',
            'login.regex' => 'Логин может содержать только латиницу, цифры и тире.',
            'phone.required' => 'Введите телефон.',
            'phone.regex' => 'Телефон может содержать только цифры.',
            'phone.min' => 'Телефон указан не полностью.',
            'phone.max' => 'Телефон слишком длинный.',
            'email.required' => 'Введите email.',
            'email.email' => 'Некорректный формат email.',
            'email.unique' => 'Этот email уже зарегистрирован.',
            'password.required' => 'Введите пароль.',
            'password.min' => 'Пароль должен быть не менее 6 символов.',
            'password.confirmed' => 'Пароли не совпадают.',
            'role.required' => 'Выберите тип аккаунта.',
            'role.in' => 'Недопустимый тип аккаунта.',
            'rules.required' => 'Необходимо согласие с правилами.',
            'rules.accepted' => 'Необходимо согласие с правилами.',
            'city.required' => 'Укажите город.',
            'primary_category_id.required_if' => 'Выберите основную категорию услуг.',
            'primary_category_id.exists' => 'Выбранная категория не найдена.',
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
            'city' => $data['city'],
            'primary_category_id' => $data['role'] === 'executor' ? ($data['primary_category_id'] ?? null) : null,
            'moderation_status' => $data['role'] === 'executor' ? 'pending' : 'approved',
        ]);

        Auth::login($user);

        return redirect()->route($user->isExecutor() ? 'executor.dashboard' : 'customer.dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }
}
