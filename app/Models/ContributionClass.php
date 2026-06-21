<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['event_id', 'name', 'amount', 'description'])]
class ContributionClass extends Model
{
    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function guests()
    {
        return $this->hasMany(Guest::class);
    }

    public function contributions()
    {
        return $this->hasMany(Contribution::class);
    }
}
