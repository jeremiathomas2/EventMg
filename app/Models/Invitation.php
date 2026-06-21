<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['guest_id', 'type', 'content', 'status', 'sent_at'])]
class Invitation extends Model
{
    public function guest()
    {
        return $this->belongsTo(Guest::class);
    }
}
