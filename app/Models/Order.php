<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'customer_id',
    'category_id',
    'subcategory_id',
    'title',
    'description',
    'city',
    'address',
    'start_date',
    'end_date',
    'budget_min',
    'budget_max',
    'status',
    'is_blocked',
    'block_reason',
    'photos',
])]
class Order extends Model
{
    protected function casts(): array
    {
        return [
            'photos' => 'array',
            'start_date' => 'date',
            'end_date' => 'date',
            'budget_min' => 'decimal:2',
            'budget_max' => 'decimal:2',
            'is_blocked' => 'boolean',
        ];
    }

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function subcategory()
    {
        return $this->belongsTo(Subcategory::class);
    }

    public function proposals()
    {
        return $this->hasMany(Proposal::class);
    }

    public function stages()
    {
        return $this->hasMany(OrderStage::class);
    }

    public function history()
    {
        return $this->hasMany(OrderStatusHistory::class);
    }

    public function acceptedProposal()
    {
        return $this->hasOne(Proposal::class)->where('status', 'accepted');
    }

    public function scopeOpenForProposals($query)
    {
        return $query->where('status', 'open')->where('is_blocked', false);
    }

    public function review()
    {
        return $this->hasOne(Review::class);
    }
}
