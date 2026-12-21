<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'name',
    'email',
    'password',
    'fio',
    'login',
    'phone',
    'role',
    'is_blocked',
    'moderation_status',
    'moderation_comment',
    'organization_name',
    'city',
    'description',
    'avatar',
    'primary_category_id',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_blocked' => 'boolean',
        ];
    }

    // ===== Связи =====

    public function primaryCategory()
    {
        return $this->belongsTo(Category::class, 'primary_category_id');
    }

    public function services()
    {
        return $this->hasMany(Service::class, 'executor_id');
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'customer_id');
    }

    public function proposals()
    {
        return $this->hasMany(Proposal::class, 'executor_id');
    }

    public function reviewsReceived()
    {
        return $this->hasMany(Review::class, 'executor_id');
    }

    public function reviewsWritten()
    {
        return $this->hasMany(Review::class, 'customer_id');
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function portfolio()
    {
        return $this->hasMany(Portfolio::class, 'executor_id');
    }

    public function appeals()
    {
        return $this->hasMany(Appeal::class);
    }

    // ===== Роли =====

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isCustomer(): bool
    {
        return $this->role === 'customer';
    }

    public function isExecutor(): bool
    {
        return $this->role === 'executor';
    }

    public function isModerated(): bool
    {
        return $this->moderation_status === 'approved';
    }

    // ===== Рейтинг и статистика =====

    public function averageRating(): float
    {
        $avg = $this->reviewsReceived()
            ->where('is_hidden', false)
            ->avg('rating');

        return $avg ? round((float) $avg, 2) : 0.0;
    }

    public function reviewsCount(): int
    {
        return $this->reviewsReceived()
            ->where('is_hidden', false)
            ->count();
    }

    public function completedOrdersCount(): int
    {
        return $this->proposals()
            ->where('status', 'accepted')
            ->whereHas('order', fn($q) => $q->where('status', 'completed'))
            ->count();
    }
}
