<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TicketDistribution extends Model
{
    use HasFactory, Auditable;

    protected $fillable = [
        'distribution_date',
        'sales_assistant_id',
        'lottery_type_id',
        'quantity_issued',
        'face_value',
        'total_value',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'distribution_date' => 'date',
            'face_value' => 'decimal:2',
            'total_value' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (TicketDistribution $dist) {
            $dist->total_value = $dist->quantity_issued * $dist->face_value;
        });
    }

    public function salesAssistant()
    {
        return $this->belongsTo(SalesAssistant::class);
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
