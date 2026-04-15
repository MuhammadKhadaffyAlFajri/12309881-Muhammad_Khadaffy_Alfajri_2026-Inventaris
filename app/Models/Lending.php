<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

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

    public function getFormattedDateAttribute()
    {
        return Carbon::parse($this->date)
            ->timezone('Asia/Jakarta')
            ->format('d M Y H:i');
    }

    public function getFormattedReturnDateAttribute()
    {
        return $this->return_date 
            ? Carbon::parse($this->return_date)
                ->timezone('Asia/Jakarta')
                ->format('d M Y H:i')
            : '-';
    }

    protected $casts = [
        'date' => 'datetime',
        'return_date' => 'datetime',
    ];
}
