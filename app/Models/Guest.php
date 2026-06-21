<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['event_id', 'name', 'phone', 'email', 'address', 'category', 'contribution_class_id'])]
class Guest extends Model
{
    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function contributionClass()
    {
        return $this->belongsTo(ContributionClass::class);
    }

    public function contributions()
    {
        return $this->hasMany(Contribution::class);
    }

    public function invitations()
    {
        return $this->hasMany(Invitation::class);
    }

    public function attendance()
    {
        return $this->hasOne(Attendance::class);
    }
}
