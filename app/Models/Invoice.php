<?php

namespace App\Models;

use App\Enums\InvoiceStatus;
use App\Traits\Ownership;
use App\Traits\Uuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use App\Scopes\OwnerScope;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;

#[ScopedBy([OwnerScope::class])]
class Invoice extends Model
{
    use Uuid;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = ['uuid', 'owner_id', 'lease_id', 'number', 'amount', 'due_date', 'status'];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'due_date' => "date:",
            'status' => InvoiceStatus::class,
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

    public function lease(): BelongsTo
    {
        return $this->belongsTo(Lease::class);
    }

    public function fine(): HasOne
    {
        return $this->hasOne(Fine::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function getTotalAmountAttribute()
    {
        $invoiceAmount = (float) $this->amount;
        $fineAmount = $this->fine ? (float) $this->fine->amount : 0;
        return $invoiceAmount + $fineAmount;
    }

    public function getPaidAmountAttribute()
    {
        return $this->payments()->sum('amount');
    }

    public function getRemainingAmountAttribute()
    {
        return $this->total_amount - $this->paid_amount;
    }
}
