<?php

namespace App\Models;

use App\Traits\Ownership;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use App\Scopes\OwnerScope;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;

#[ScopedBy([OwnerScope::class])]
class Tenant extends Model
{
    // use Ownership;

    /** @use HasFactory<\Database\Factories\TenantFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = ['owner_id', 'user_id', 'first_name', 'last_name', 'phone_number', 'address', 'active'];

    // ,'image','driving_licence'

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'active' => "boolean",
            'created_at' => "datetime",
        ];
    }

    /**
     * Get the tenant email.
     */
    public function getEmailAttribute()
    {
        return $this->user->email;
    }

    /**
     * Get the tenant full name.
     */
    public function getFullnameAttribute()
    {
        return "$this->first_name $this->last_name";
    }

    /**
     * Get the tenant image.
     */
    public function getImageAttribute()
    {
        return $this->images()->first()?->url;
    }

    /**
     * Get the tenant image.
     */
    public function getDrivingLicenceAttribute()
    {
        return $this->images()->latest()?->first()?->url;
    }

    /**
     * Get the property's owner.
     */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function leases(): HasMany
    {
        return $this->hasMany(Lease::class);
    }

    /**
     * Get the tenant's images.
     */
    public function images(): MorphMany
    {
        return $this->morphMany(Image::class, 'imageable');
    }
}
