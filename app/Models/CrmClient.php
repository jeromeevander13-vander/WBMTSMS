<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CrmClient extends Model
{
    use HasFactory;

    protected $fillable = [
        'owner_id',
        'client_id',
        'name',
        'email',
        'phone',
        'type',
        'stamps',
        'visits',
        'last_visit',
    ];

    protected function casts(): array
    {
        return [
            'last_visit' => 'date',
        ];
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(User::class, 'client_id');
    }
}
