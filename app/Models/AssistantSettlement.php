<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssistantSettlement extends Model
{
    use HasFactory, Auditable;

    protected $fillable = [
        'settlement_date',
        'sales_assistant_id',
        'total_issued_value',
        'cash_returned',
        'winnings_returned',
        'total_returned',
        'balance',
        'status',
        'notes',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'settlement_date' => 'date',
            'total_issued_value' => 'decimal:2',
            'cash_returned' => 'decimal:2',
            'winnings_returned' => 'decimal:2',
            'total_returned' => 'decimal:2',
            'balance' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (AssistantSettlement $settlement) {
            $settlement->total_returned = $settlement->cash_returned + $settlement->winnings_returned;
            $settlement->balance = $settlement->total_returned - $settlement->total_issued_value;

            if ($settlement->balance == 0) {
                $settlement->status = 'balanced';
            } elseif ($settlement->balance < 0) {
                $settlement->status = 'shortage';
            } else {
                $settlement->status = 'excess';
            }
        });
    }

    public function salesAssistant()
    {
        return $this->belongsTo(SalesAssistant::class);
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
