<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Bunar extends Model
{
    use HasFactory;

    protected $table = 'bunari';

    protected $fillable = [
        'lokacija',
    ];

    public function frekvencije(): HasMany
    {
        return $this->hasMany(BunarFrekvencija::class, 'bunar_id');
    }

    public function potrosnje(): HasMany
    {
        return $this->hasMany(Potrosnja::class, 'bunar_id');
    }

    /**
     * Trenutno aktivna frekvencija (bez end_date ili end_date u buducnosti).
     */
    public function aktivnaFrekvencija()
    {
        return $this->frekvencije()
            ->where(function ($q) {
                $q->whereNull('end_date')->orWhere('end_date', '>=', now()->toDateString());
            })
            ->orderByDesc('start_date')
            ->first();
    }
}
