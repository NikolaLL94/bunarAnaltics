<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BunarFrekvencija extends Model
{
    use HasFactory;

    protected $table = 'bunari_frekvencije';

    protected $fillable = [
        'bunar_id',
        'frekvencija',
        'start_date',
        'end_date',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function bunar(): BelongsTo
    {
        return $this->belongsTo(Bunar::class, 'bunar_id');
    }
}
