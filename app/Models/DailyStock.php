<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DailyStock extends Model
{
    use HasFactory, Auditable;

    protected $fillable = [
        'stock_date',
        'lottery_type_id',
        'quantity',
        'face_value',
        'total_value',
        'notes',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'stock_date' => 'date',
            'face_value' => 'decimal:2',
            'total_value' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (DailyStock $stock) {
            $stock->total_value = $stock->quantity * $stock->face_value;
        });
    }

    public function lotteryType()
    {
        return $this->belongsTo(LotteryType::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
