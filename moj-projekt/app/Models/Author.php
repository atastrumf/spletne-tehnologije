<?php

namespace App\Models;

use Database\Factories\AuthorFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Author extends Model
{
    /** @use HasFactory<AuthorFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'birth_year',
        'nationality',
        'bio',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'birth_year' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function shows(): HasMany
    {
        return $this->hasMany(Show::class);
    }

    public function fullName(): string
    {
        return $this->first_name.' '.$this->last_name;
    }
}
