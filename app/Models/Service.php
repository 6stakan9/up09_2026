<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'executor_id',
    'category_id',
    'subcategory_id',
    'name',
    'description',
    'min_price',
    'unit',
    'image',
])]
class Service extends Model
{
    public function executor()
    {
        return $this->belongsTo(User::class, 'executor_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function subcategory()
    {
        return $this->belongsTo(Subcategory::class);
    }
}
