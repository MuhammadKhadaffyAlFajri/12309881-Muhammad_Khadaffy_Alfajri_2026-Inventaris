<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Item extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'total',
        'repair',
        'ending',
    ];

    public function getLendingTotalAttribute()
    {
        return $this->lendings()->where('returned', false)->sum('total_lent');
    }

    public function getAvailableCountAttribute()
    {
        return $this->total - ($this->repair + $this->ending + $this->lending_total);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function lendings(): HasMany
    {
        return $this->hasMany(Lending::class);
    }
}
