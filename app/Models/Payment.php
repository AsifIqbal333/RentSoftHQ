<?php

namespace App\Models;

use App\Enums\PaymentMode;
use App\Enums\PaymentType;
use App\Traits\Ownership;
use App\Traits\Uuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;
use App\Scopes\OwnerScope;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;

#[ScopedBy([OwnerScope::class])]
class Payment extends Model
{
    use Uuid;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = ['uuid', 'owner_id', 'invoice_id', 'reference_id', 'amount', 'mode', 'type', 'paid_at', 'previous_balance'];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'mode' => PaymentMode::class,
            'type' => PaymentType::class,
            'paid_at' => 'date',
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

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    public function lease(): HasOneThrough
    {
        return $this->hasOneThrough(Lease::class, Invoice::class, 'id', 'id', 'invoice_id', 'lease_id');
    }
}
