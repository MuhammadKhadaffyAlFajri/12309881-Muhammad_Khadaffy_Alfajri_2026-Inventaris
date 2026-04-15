<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Lending extends Model
{
    use HasFactory;

    protected $fillable = [
        'item_id',
        'name',
        'keterangan',
        'date',
        'total_lent',
        'returned',
        'return_date',
        'user_name',
    ];

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }

    public function getFormattedDateAttribute(): string
    {
        if ($this->date && $this->date instanceof \Carbon\Carbon) {
            return $this->date->tz('Asia/Jakarta')->locale('id')->translatedFormat('l, d F Y - H:i');
        }
        return '-';
    }

    public function getFormattedReturnDateAttribute(): string
    {
        if ($this->return_date && $this->return_date instanceof \Carbon\Carbon) {
            return $this->return_date->tz('Asia/Jakarta')->locale('id')->translatedFormat('l, d F Y - H:i');
        }
        return '-';
    }

    protected $casts = [
        'date' => 'datetime',
        'return_date' => 'datetime',
    ];
}
