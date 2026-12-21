<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PublicController;

use App\Http\Controllers\Customer\CustomerAppealController;
use App\Http\Controllers\Customer\CustomerDashboardController;
use App\Http\Controllers\Customer\CustomerOrderController;
use App\Http\Controllers\Customer\CustomerProposalController;
use App\Http\Controllers\Customer\CustomerStageController;
use App\Http\Controllers\Customer\CustomerReviewController;
use App\Http\Controllers\Customer\CustomerProfileController;

use App\Http\Controllers\Executor\ExecutorDashboardController;
use App\Http\Controllers\Executor\ExecutorProfileController;
use App\Http\Controllers\Executor\ExecutorServiceController;
use App\Http\Controllers\Executor\ExecutorOrderController;
use App\Http\Controllers\Executor\ExecutorProposalController;
use App\Http\Controllers\Executor\ExecutorStageController;

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminCategoryController;
use App\Http\Controllers\Admin\AdminSubcategoryController;
use App\Http\Controllers\Admin\AdminModerationController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\AdminAppealController;
use App\Http\Controllers\Admin\AdminReviewController;
use App\Http\Controllers\Admin\AdminStatsController;

use Illuminate\Support\Facades\Route;

// ===== Публичные страницы =====
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/services', [PublicController::class, 'services'])->name('services.index');
Route::get('/services/{service}', [PublicController::class, 'serviceShow'])->name('services.show');
Route::get('/executors', [PublicController::class, 'executors'])->name('executors.index');
Route::get('/executors/{executor}', [PublicController::class, 'executorShow'])->name('executors.show');
Route::get('/how-it-works', [PublicController::class, 'how'])->name('how');
Route::get('/contacts', [PublicController::class, 'contacts'])->name('contacts');
Route::post('/contacts', [PublicController::class, 'contactsStore'])->name('contacts.store');
Route::get('/search', [PublicController::class, 'search'])->name('search');

// ===== Авторизация =====
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// ===== Уведомления (для всех авторизованных) =====
Route::middleware('auth')->group(function () {
    Route::get('/notifications/unread-count', [NotificationController::class, 'unreadCount'])->name('notifications.unread_count');
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'markRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read_all');
});

// ===== Кабинет заказчика =====
Route::middleware(['auth', 'role:customer'])
    ->prefix('customer')
    ->name('customer.')
    ->group(function () {
        Route::get('/dashboard', [CustomerDashboardController::class, 'index'])->name('dashboard');

        // Заявки
        Route::resource('orders', CustomerOrderController::class);
        Route::post('/orders/{order}/complete', [CustomerOrderController::class, 'confirmComplete'])->name('orders.confirm');
        Route::post('/orders/{order}/rework', [CustomerOrderController::class, 'sendToRework'])->name('orders.rework');
        Route::post('/orders/{order}/cancel', [CustomerOrderController::class, 'cancel'])->name('orders.cancel');
        Route::post('/orders/{order}/cancel-via-appeal', [CustomerOrderController::class, 'cancelViaAppeal'])->name('orders.cancel_appeal');

        // Предложения
        Route::post('/orders/{order}/proposals/{proposal}/accept', [CustomerProposalController::class, 'accept'])->name('proposals.accept');
        Route::post('/orders/{order}/proposals/{proposal}/reject', [CustomerProposalController::class, 'reject'])->name('proposals.reject');

        // Этапы
        Route::post('/orders/{order}/stages/{stage}/approve', [CustomerStageController::class, 'approve'])->name('stages.approve');
        Route::post('/orders/{order}/stages/{stage}/rework', [CustomerStageController::class, 'rework'])->name('stages.rework');

        // Отзыв
        Route::post('/orders/{order}/review', [CustomerReviewController::class, 'store'])->name('reviews.store');

        // Профиль
        Route::get('/profile', [CustomerProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [CustomerProfileController::class, 'update'])->name('profile.update');

        // Обращения
        Route::get('/appeals', [CustomerAppealController::class, 'index'])->name('appeals.index');
        Route::get('/appeals/create', [CustomerAppealController::class, 'create'])->name('appeals.create');
        Route::post('/appeals', [CustomerAppealController::class, 'store'])->name('appeals.store');
        Route::get('/appeals/{appeal}', [CustomerAppealController::class, 'show'])->name('appeals.show');
        Route::post('/appeals/{appeal}/message', [CustomerAppealController::class, 'sendMessage'])->name('appeals.message');
    });

// ===== Кабинет исполнителя =====
Route::middleware(['auth', 'role:executor'])
    ->prefix('executor')
    ->name('executor.')
    ->group(function () {
        Route::get('/dashboard', [ExecutorDashboardController::class, 'index'])->name('dashboard');

        // Профиль
        Route::get('/profile', [ExecutorProfileController::class, 'show'])->name('profile.show');
        Route::get('/profile/edit', [ExecutorProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [ExecutorProfileController::class, 'update'])->name('profile.update');
        Route::post('/profile/submit', [ExecutorProfileController::class, 'submitModeration'])->name('profile.submit');

        // Портфолио
        Route::post('/portfolio', [ExecutorProfileController::class, 'addPortfolio'])->name('portfolio.add');
        Route::delete('/portfolio/{portfolio}', [ExecutorProfileController::class, 'deletePortfolio'])->name('portfolio.delete');

        // Услуги
        Route::resource('services', ExecutorServiceController::class)->except(['show']);

        // Доступные заявки
        Route::get('/orders/available', [ExecutorOrderController::class, 'available'])->name('orders.available');
        Route::get('/orders/available/{order}', [ExecutorOrderController::class, 'showAvailable'])->name('orders.show_available');

        // Предложения
        Route::post('/orders/{order}/proposals', [ExecutorProposalController::class, 'store'])->name('proposals.store');
        Route::get('/proposals/{proposal}/edit', [ExecutorProposalController::class, 'edit'])->name('proposals.edit');
        Route::put('/proposals/{proposal}', [ExecutorProposalController::class, 'update'])->name('proposals.update');
        Route::post('/proposals/{proposal}/withdraw', [ExecutorProposalController::class, 'withdraw'])->name('proposals.withdraw');

        // Мои заказы
        Route::get('/orders/my', [ExecutorOrderController::class, 'myOrders'])->name('orders.my');
        Route::get('/orders/my/{order}', [ExecutorOrderController::class, 'showMy'])->name('orders.show_my');
        Route::post('/orders/{order}/submit', [ExecutorOrderController::class, 'submitForReview'])->name('orders.submit');

        // Этапы
        Route::post('/orders/{order}/stages', [ExecutorStageController::class, 'store'])->name('stages.store');
        Route::put('/stages/{stage}', [ExecutorStageController::class, 'update'])->name('stages.update');
        Route::delete('/stages/{stage}', [ExecutorStageController::class, 'destroy'])->name('stages.destroy');
        Route::post('/stages/{stage}/start', [ExecutorStageController::class, 'start'])->name('stages.start');
        Route::post('/stages/{stage}/submit', [ExecutorStageController::class, 'submit'])->name('stages.submit');
    });

// ===== Админка =====
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login']);

    Route::middleware(['auth', 'role:admin'])->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/stats', [AdminStatsController::class, 'index'])->name('stats.index');

        // Категории и подкатегории
        Route::resource('categories', AdminCategoryController::class);
        Route::resource('subcategories', AdminSubcategoryController::class);

        // Модерация исполнителей
        Route::get('/executors/moderation', [AdminModerationController::class, 'index'])->name('moderation.index');
        Route::post('/executors/{executor}/approve', [AdminModerationController::class, 'approve'])->name('moderation.approve');
        Route::post('/executors/{executor}/reject', [AdminModerationController::class, 'reject'])->name('moderation.reject');
        Route::post('/executors/{executor}/suspend', [AdminModerationController::class, 'suspend'])->name('moderation.suspend');
        Route::post('/executors/{executor}/resume', [AdminModerationController::class, 'resume'])->name('moderation.resume');

        // Пользователи
        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::get('/users/{user}', [AdminUserController::class, 'show'])->name('users.show');
        Route::get('/users/{user}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [AdminUserController::class, 'update'])->name('users.update');
        Route::post('/users/{user}/block', [AdminUserController::class, 'block'])->name('users.block');
        Route::post('/users/{user}/unblock', [AdminUserController::class, 'unblock'])->name('users.unblock');

        // Заказы
        Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
        Route::post('/orders/{order}/block', [AdminOrderController::class, 'block'])->name('orders.block');
        Route::post('/orders/{order}/unblock', [AdminOrderController::class, 'unblock'])->name('orders.unblock');

        // Обращения
        Route::get('/appeals', [AdminAppealController::class, 'index'])->name('appeals.index');
        Route::get('/appeals/{appeal}', [AdminAppealController::class, 'show'])->name('appeals.show');
        Route::post('/appeals/{appeal}/reply', [AdminAppealController::class, 'reply'])->name('appeals.reply');

        // Отзывы
        Route::get('/reviews', [AdminReviewController::class, 'index'])->name('reviews.index');
        Route::post('/reviews/{review}/toggle', [AdminReviewController::class, 'toggle'])->name('reviews.toggle');
    });
});
