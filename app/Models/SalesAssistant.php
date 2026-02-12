<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalesAssistant extends Model
{
    use HasFactory, Auditable;

    protected $fillable = [
        'name',
        'phone',
        'nic',
        'address',
        'is_active',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function ticketDistributions()
    {
        return $this->hasMany(TicketDistribution::class);
    }

    public function settlements()
    {
        return $this->hasMany(AssistantSettlement::class);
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
