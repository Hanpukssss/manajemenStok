<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DailyRevenue extends Model
{
    /** @use HasFactory<\Database\Factories\DailyRevenueFactory> */
    use HasFactory;

    protected $fillable = [
        'revenue_date',
        'amount',
        'note',
    ];

    protected function casts(): array
    {
        return [
            'revenue_date' => 'date',
            'amount' => 'integer',
        ];
    }
}
