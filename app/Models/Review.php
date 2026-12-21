<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'order_id',
    'customer_id',
    'executor_id',
    'rating',
    'comment',
    'is_hidden',
    'hide_reason',
])]
class Review extends Model
{
    protected function casts(): array
    {
        return [
            'is_hidden' => 'boolean',
        ];
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function executor()
    {
        return $this->belongsTo(User::class, 'executor_id');
    }
}
