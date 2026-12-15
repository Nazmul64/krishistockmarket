<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SectorInvestor extends Model
{
    use HasFactory;

    protected $table = 'sector_investors';

    protected $fillable = [
        'sector_slug',
        'sector_name',
        'application_id',
        'investor_code',
        'name',
        'phone',
        'email',
        'nid_number',
        'address',
        'photo',
        'investment_amount',
        'profit_rate',
        'payout_cycle',
        'duration_years',
        'expected_periodic_profit',
        'expected_total_profit',
        'total_return_with_profit',
        'total_profit_paid',
        'start_date',
        'maturity_date',
        'status',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'investment_amount' => 'decimal:2',
        'profit_rate' => 'decimal:2',
        'expected_periodic_profit' => 'decimal:2',
        'expected_total_profit' => 'decimal:2',
        'total_return_with_profit' => 'decimal:2',
        'total_profit_paid' => 'decimal:2',
        'start_date' => 'date',
        'maturity_date' => 'date',
    ];

    public function payouts()
    {
        return $this->hasMany(SectorInvestorPayout::class, 'sector_investor_id')->latest('payout_date')->latest('id');
    }

    public function application()
    {
        return $this->belongsTo(BusinessApplication::class, 'application_id');
    }

    public function getRemainingProfitAttribute(): float
    {
        return max(0, (float) $this->expected_total_profit - (float) $this->total_profit_paid);
    }

    public function getPayoutCycleLabelAttribute(): string
    {
        return match ($this->payout_cycle) {
            'monthly' => 'মাসিক (Monthly)',
            'quarterly' => 'ত্রৈমাসিক (Quarterly)',
            'yearly' => 'বাৎসরিক (Yearly)',
            'maturity' => 'মেয়াদ শেষে (At Maturity)',
            default => ucfirst((string) $this->payout_cycle),
        };
    }

    public function recalculateTotalPaid(): void
    {
        $total = (float) $this->payouts()->sum('amount');
        $this->update(['total_profit_paid' => $total]);
    }
}
