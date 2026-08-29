<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Protok extends Model
{
    use HasFactory;

    protected $table = 'protok';

    protected $fillable = [
        'godina',
        'mesec',
        //'broj_dana',
        //'broj_sati',
        'bunar_id',
    ];

    public function bunar(): BelongsTo
    {
        return $this->belongsTo(Bunar::class, 'bunar_id');
    }

    public static function naziviMeseci(): array
    {
        return [
            1 => 'Januar', 2 => 'Februar', 3 => 'Mart', 4 => 'April',
            5 => 'Maj', 6 => 'Jun', 7 => 'Jul', 8 => 'Avgust',
            9 => 'Septembar', 10 => 'Oktobar', 11 => 'Novembar', 12 => 'Decembar',
        ];
    }
}
