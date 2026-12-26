<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'photo_path',
        'role',
        'owner_id',
        'branch_id',
        'position',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function owner()
    {
        return $this->belongsTo(self::class, 'owner_id');
    }

    public function branches()
    {
        return $this->hasMany(Branch::class, 'owner_id');
    }

    public function services()
    {
        return $this->hasMany(Service::class, 'owner_id');
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function staffMembers()
    {
        return $this->hasMany(self::class, 'owner_id');
    }

    public function sales()
    {
        return $this->hasMany(Sale::class, 'cashier_id');
    }

    // ── New normalized relationships ───────────────────────────────────────────

    /** The salon business profile owned by this user (salon_owner only). */
    public function salon()
    {
        return $this->hasOne(Salon::class, 'owner_id');
    }

    /** The registration application submitted by this owner (salon_owner only). */
    public function application()
    {
        return $this->hasOne(OwnerApplication::class, 'owner_id');
    }

    /** The loyalty reward program configured by this owner (salon_owner only). */
    public function loyaltyProgram()
    {
        return $this->hasOne(LoyaltyProgram::class, 'owner_id');
    }

    // ── Accessors for normalized relationships ───────────────────────────────

    public function getSalonNameAttribute(): ?string
    {
        return $this->salon?->name;
    }

    public function getSalonAddressAttribute(): ?string
    {
        return $this->salon?->address;
    }

    public function getSalonPhoneAttribute(): ?string
    {
        return $this->salon?->phone;
    }

    public function getStatusAttribute(): string
    {
        if ($this->role === 'salon_owner') {
            return $this->application?->status ?? 'approved';
        }
        return 'approved';
    }

    public function getValidIdPathAttribute(): ?string
    {
        return $this->application?->valid_id_path;
    }

    public function getBusinessPermitPathAttribute(): ?string
    {
        return $this->application?->business_permit_path;
    }

    public function getRejectionReasonAttribute(): ?string
    {
        return $this->application?->rejection_reason;
    }

    public function getLoyaltyRewardAttribute(): string
    {
        return $this->loyaltyProgram?->reward ?? 'Free Hair Treatment';
    }

    public function getLoyaltyStampsRequiredAttribute(): int
    {
        return $this->loyaltyProgram?->stamps_required ?? 5;
    }

    public function getLoyaltySpendRequiredAttribute(): float
    {
        return (float) ($this->loyaltyProgram?->spend_required ?? 30.00);
    }
}
