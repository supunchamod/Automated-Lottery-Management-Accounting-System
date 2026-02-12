<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LotteryType extends Model
{
    use HasFactory, Auditable;

    protected $fillable = [
        'name',
        'category',
        'face_value',
        'description',
        'is_active',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'face_value' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function dailyStocks()
    {
        return $this->hasMany(DailyStock::class);
    }

    public function ticketDistributions()
    {
        return $this->hasMany(TicketDistribution::class);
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
