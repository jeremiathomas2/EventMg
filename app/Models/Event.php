<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['user_id', 'name', 'type', 'date', 'time', 'venue', 'description', 'expected_guests', 'status'])]
class Event extends Model
{
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function guests()
    {
        return $this->hasMany(Guest::class);
    }

    public function contributionClasses()
    {
        return $this->hasMany(ContributionClass::class);
    }
}
