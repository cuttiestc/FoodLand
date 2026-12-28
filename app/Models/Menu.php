<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    // ... ($fillable dan relasi yang sudah ada biarkan saja) ...

    public function getAutoDiscountPercentAttribute(): int
    {
        $hour = now()->hour;

        if ($hour >= 21) return 20;
        if ($hour >= 20) return 10;
        if ($hour >= 19) return 5;

        return 0;
    }

    public function getFinalPriceAttribute(): int
    {
        $percent = $this->auto_discount_percent;
        $discounted = $this->original_price - ($this->original_price * $percent / 100);

        return (int) round($discounted);
    }
}