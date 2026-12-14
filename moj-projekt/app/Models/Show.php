<?php

namespace App\Models;

use Database\Factories\ShowFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Show extends Model
{
    /** @use HasFactory<ShowFactory> */
    use HasFactory, SoftDeletes;

    /** Zvrsti predstav: koda v bazi => ime za prikaz (po abecedi). */
    public const GENRES = [
        'balet' => 'balet',
        'drama' => 'drama',
        'komedija' => 'komedija',
        'muzikal' => 'muzikal',
        'opera' => 'opera',
        'tragedija' => 'tragedija',
    ];

    /** Odri gledališča. */
    public const STAGES = [
        'velik' => 'Veliki oder',
        'mali' => 'Mali oder',
        'studio' => 'Studio',
    ];

    protected $fillable = [
        'author_id',
        'title',
        'subtitle',
        'director',
        'genre',
        'stage',
        'duration',
        'ticket_price',
        'is_on_program',
        'premiere_at',
    ];

    protected function casts(): array
    {
        return [
            'duration' => 'integer',
            'ticket_price' => 'decimal:2',
            'is_on_program' => 'boolean',
            'premiere_at' => 'date',
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(Author::class);
    }

    public function genreLabel(): string
    {
        return self::GENRES[$this->genre] ?? $this->genre;
    }

    public function stageLabel(): string
    {
        return self::STAGES[$this->stage] ?? $this->stage;
    }

    /** Trajanje v obliki »2 h 15 min«. */
    public function durationLabel(): string
    {
        $hours = intdiv($this->duration, 60);
        $minutes = $this->duration % 60;

        return trim(($hours ? "$hours h " : '').($minutes ? "$minutes min" : ''));
    }
}
