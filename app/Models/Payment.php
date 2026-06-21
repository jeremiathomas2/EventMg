<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['contribution_id', 'amount', 'payment_method', 'transaction_reference', 'status', 'notes'])]
class Payment extends Model
{
    public function contribution()
    {
        return $this->belongsTo(Contribution::class);
    }
}
