<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LandTradeRequest extends Model
{
    use HasFactory;

    protected $table = 'land_trade_requests';

    protected $fillable = [
        'request_code',
        'role_type',
        'name',
        'phone',
        'email',
        'address',
        'land_type',
        'district',
        'upazila',
        'mouza',
        'land_location',
        'land_area',
        'dag_number',
        'khatian_number',
        'expected_price',
        'description',
        'land_image',
        'source_platform',
        'status',
        'admin_notes',
    ];

    public function getRoleLabelAttribute(): string
    {
        return $this->role_type === 'seller'
            ? 'বিক্রেতা (জমি বিক্রি)'
            : 'ক্রেতা (জমি ক্রয়)';
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'pending' => '<span class="badge bg-warning text-dark">অপেক্ষমান (Pending)</span>',
            'contacted' => '<span class="badge bg-info text-white">যোগাযোগ হয়েছে</span>',
            'verified' => '<span class="badge bg-primary text-white">যাচাইকৃত (Verified)</span>',
            'completed' => '<span class="badge bg-success text-white">সম্পন্ন (Completed)</span>',
            'rejected' => '<span class="badge bg-danger text-white">বাতিল (Rejected)</span>',
            default => '<span class="badge bg-secondary">' . ucfirst((string) $this->status) . '</span>',
        };
    }
}
