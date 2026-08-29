<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Potrosnja extends Model
{
    use HasFactory;

    protected $table = 'potrosnje';

    protected $fillable = [
        'bunar_id',
        'godina',
        'mesec',
        'utrosak_vode',
        'utrosak_kanalizacije',
        'cena',
    ];

    protected $casts = [
        'godina' => 'integer',
        'mesec' => 'integer',
        'utrosak_vode' => 'decimal:2',
        'utrosak_kanalizacije' => 'decimal:2',
        'cena' => 'decimal:2',
    ];

    public function bunar(): BelongsTo
    {
        return $this->belongsTo(Bunar::class);
    }

    public static function naziviMeseci(): array
    {
        return [
            1 => 'Januar',
            2 => 'Februar',
            3 => 'Mart',
            4 => 'April',
            5 => 'Maj',
            6 => 'Jun',
            7 => 'Jul',
            8 => 'Avgust',
            9 => 'Septembar',
            10 => 'Oktobar',
            11 => 'Novembar',
            12 => 'Decembar',
        ];
    }
}
