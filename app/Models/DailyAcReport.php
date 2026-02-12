<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DailyAcReport extends Model
{
    use HasFactory, Auditable;

    protected $fillable = [
        'report_date',
        'cash_5000_count',
        'cash_2000_count',
        'cash_1000_count',
        'cash_500_count',
        'cash_100_count',
        'cash_50_count',
        'cash_20_count',
        'cash_10_count',
        'coins_total',
        'cash_total',
        'total_winnings',
        'bank_deposits',
        'total_expenses',
        'total_tickets_sold_value',
        'grand_total',
        'discrepancy',
        'discrepancy_status',
        'is_finalized',
        'notes',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'report_date' => 'date',
            'cash_total' => 'decimal:2',
            'total_winnings' => 'decimal:2',
            'bank_deposits' => 'decimal:2',
            'total_expenses' => 'decimal:2',
            'total_tickets_sold_value' => 'decimal:2',
            'grand_total' => 'decimal:2',
            'discrepancy' => 'decimal:2',
            'coins_total' => 'decimal:2',
            'is_finalized' => 'boolean',
        ];
    }

    /**
     * Calculate cash total from denomination breakdown.
     */
    public function calculateCashTotal(): float
    {
        return ($this->cash_5000_count * 5000)
            + ($this->cash_2000_count * 2000)
            + ($this->cash_1000_count * 1000)
            + ($this->cash_500_count * 500)
            + ($this->cash_100_count * 100)
            + ($this->cash_50_count * 50)
            + ($this->cash_20_count * 20)
            + ($this->cash_10_count * 10)
            + $this->coins_total;
    }

    /**
     * Calculate grand total and discrepancy.
     */
    public function calculateTotals(): void
    {
        $this->cash_total = $this->calculateCashTotal();
        $this->grand_total = $this->cash_total + $this->total_winnings + $this->bank_deposits - $this->total_expenses;
        $this->discrepancy = $this->grand_total - $this->total_tickets_sold_value;

        if ($this->discrepancy == 0) {
            $this->discrepancy_status = 'balanced';
        } elseif ($this->discrepancy > 0) {
            $this->discrepancy_status = 'excess';
        } else {
            $this->discrepancy_status = 'shortage';
        }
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
