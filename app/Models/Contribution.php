<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['guest_id', 'contribution_class_id', 'expected_amount', 'paid_amount', 'deadline', 'status'])]
class Contribution extends Model
{
    public function guest()
    {
        return $this->belongsTo(Guest::class);
    }

    public function contributionClass()
    {
        return $this->belongsTo(ContributionClass::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}
