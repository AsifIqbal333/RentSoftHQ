<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactusQuery extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = ['name', 'email', 'phone', 'subject', 'message', 'is_read'];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'active' => 'is_read',
        ];
    }
}
