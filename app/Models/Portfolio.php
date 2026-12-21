<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['executor_id', 'image', 'caption'])]
class Portfolio extends Model
{
    public function executor()
    {
        return $this->belongsTo(User::class, 'executor_id');
    }
}
