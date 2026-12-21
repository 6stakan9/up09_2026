<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'order_id',
    'name',
    'description',
    'planned_end',
    'actual_end',
    'price',
    'status',
    'rework_reason',
    'photos',
])]
class OrderStage extends Model
{
    protected function casts(): array
    {
        return [
            'planned_end' => 'date',
            'actual_end' => 'date',
            'price' => 'decimal:2',
            'photos' => 'array',
        ];
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
