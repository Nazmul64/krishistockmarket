<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SectorInvestorPayout extends Model
{
    use HasFactory;

    protected $table = 'sector_investor_payouts';

    protected $fillable = [
        'sector_investor_id',
        'amount',
        'payout_date',
        'payout_period',
        'payment_method',
        'reference_no',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'payout_date' => 'date',
    ];

    public function investor()
    {
        return $this->belongsTo(SectorInvestor::class, 'sector_investor_id');
    }
}
