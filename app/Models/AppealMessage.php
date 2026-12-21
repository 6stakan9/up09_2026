<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['appeal_id', 'user_id', 'message'])]
class AppealMessage extends Model
{
    public function appeal()
    {
        return $this->belongsTo(Appeal::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
