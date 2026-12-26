<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Branch extends Model
{
    protected $fillable = [
        'owner_id',
        'branch_name',
        'branch_address',
        'branch_phone',
        'valid_id_path',
        'business_permit_path',
        'status',
        'rejection_reason',
    ];

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }
}
