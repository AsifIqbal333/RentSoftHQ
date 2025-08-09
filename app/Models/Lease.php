<?php

namespace App\Models;

use App\Traits\Ownership;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Scopes\OwnerScope;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;

#[ScopedBy([OwnerScope::class])]
class Lease extends Model
{
    // use Ownership;

    /** @use HasFactory<\Database\Factories\LeaseFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = ['owner_id', 'property_id', 'tenant_id', 'amount', 'due_date', 'grace_days', 'started_at', 'ended_at', 'active'];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'due_date' => "int",
            'grace_days' => "int",
            'started_at' => "datetime",
            'ended_at' => "datetime",
            'active' => "boolean",
            'created_at' => "datetime",
        ];
    }

    /**
     * Get the property's owner.
     */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }
}
