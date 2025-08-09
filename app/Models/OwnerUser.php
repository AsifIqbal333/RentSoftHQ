<?php

namespace App\Models;

use App\Traits\Ownership;
use Illuminate\Database\Eloquent\Model;
use App\Scopes\OwnerScope;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;

#[ScopedBy([OwnerScope::class])]
class OwnerUser extends Model
{
    use Ownership;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = ['owner_id', 'user_id'];
}
