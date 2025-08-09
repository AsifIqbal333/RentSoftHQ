<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Enums\UserRole;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Cashier\Billable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, Billable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'role_id',
        'name',
        'username',
        'email',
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
            'created_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function plan(): Plan|null
    {
        $subscription = $this->subscription('default');
        if (!$subscription) {
            return null;
        }

        $plan = Plan::where('stripe_price_id', $subscription->stripe_price)->first();
        return $plan;
    }

    public function isAdmin(): bool
    {
        return $this->role_id == UserRole::ADMIN->value;
    }

    public function isOwner(): bool
    {
        return $this->role_id == UserRole::OWNER->value;
    }

    public function isManager(): bool
    {
        return $this->role_id == UserRole::MANAGER->value;
    }

    public function isUser(): bool
    {
        return $this->role_id == UserRole::USER->value;
    }

    public function isTenant(): bool
    {
        return $this->role_id == UserRole::TENANT->value;
    }
}
