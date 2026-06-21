<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['guest_id', 'rsvp_status', 'responded_at', 'notes'])]
class Attendance extends Model
{
    public function guest()
    {
        return $this->belongsTo(Guest::class);
    }
}
