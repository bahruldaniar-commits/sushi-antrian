<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = ['name', 'prefix', 'min_people', 'max_people'];

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }

    /** Kategori yang cocok untuk jumlah orang tertentu. */
    public static function forPartySize(int $size): ?self
    {
        return static::where('min_people', '<=', $size)
            ->where(fn ($q) => $q->whereNull('max_people')->orWhere('max_people', '>=', $size))
            ->orderBy('min_people')
            ->first();
    }

    public function getRangeLabelAttribute(): string
    {
        return $this->max_people
            ? "{$this->min_people}–{$this->max_people} orang"
            : "{$this->min_people}+ orang";
    }
}
