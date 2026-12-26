<?php

namespace Database\Factories;

use App\Models\OwnerApplication;
use App\Models\Salon;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    public function create($attributes = [], ?Model $parent = null)
    {
        $virtualKeys = [
            'status', 'salon_name', 'salon_address', 'salon_phone',
            'valid_id_path', 'business_permit_path', 'rejection_reason'
        ];

        $virtuals = [];
        if (is_array($attributes)) {
            foreach ($virtualKeys as $key) {
                if (array_key_exists($key, $attributes)) {
                    $virtuals[$key] = $attributes[$key];
                    unset($attributes[$key]);
                }
            }
        }

        $user = parent::create($attributes, $parent);

        if (($user->role === 'salon_owner') || !empty($virtuals)) {
            $salonName = $virtuals['salon_name'] ?? ('Salon ' . $user->name);
            $salonAddress = $virtuals['salon_address'] ?? '123 Main St';
            $salonPhone = $virtuals['salon_phone'] ?? '555-0199';

            Salon::updateOrCreate(
                ['owner_id' => $user->id],
                [
                    'name' => $salonName,
                    'address' => $salonAddress,
                    'phone' => $salonPhone,
                ]
            );

            $status = $virtuals['status'] ?? 'approved';
            $validId = $virtuals['valid_id_path'] ?? null;
            $permit = $virtuals['business_permit_path'] ?? null;
            $rejection = $virtuals['rejection_reason'] ?? null;

            OwnerApplication::updateOrCreate(
                ['owner_id' => $user->id],
                [
                    'status' => $status,
                    'valid_id_path' => $validId,
                    'business_permit_path' => $permit,
                    'rejection_reason' => $rejection,
                ]
            );
        }

        return $user;
    }
}
