<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MemberWelfareRequest extends Model
{
    use HasFactory;

    protected $table = 'member_welfare_requests';

    protected $fillable = [
        'request_code',
        'user_id',
        'card_number',
        'member_name',
        'member_phone',
        'member_address',
        'category',
        'beneficiary_name',
        'beneficiary_relation',
        'institution_name',
        'sub_purpose',
        'event_or_admission_date',
        'requested_amount',
        'approved_amount',
        'description',
        'document_file',
        'source_platform',
        'status',
        'admin_notes',
    ];

    protected $casts = [
        'requested_amount' => 'decimal:2',
        'approved_amount' => 'decimal:2',
        'event_or_admission_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function getCategoryLabelAttribute(): string
    {
        return match ($this->category) {
            'healthcare' => 'হাসপাতাল ও স্বাস্থ্যসেবা',
            'education' => 'স্কুল, কলেজ ও মাদ্রাসা',
            'social_marriage' => 'সামাজিক ও বিবাহ সহায়তা',
            default => ucfirst((string) $this->category),
        };
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'pending' => '<span class="badge bg-warning text-dark">অপেক্ষমান (Pending)</span>',
            'under_review' => '<span class="badge bg-info text-white">যাচাই চলছে (Reviewing)</span>',
            'approved' => '<span class="badge bg-primary text-white">অনুমোদিত (Approved)</span>',
            'disbursed' => '<span class="badge bg-success text-white">সহায়তা প্রদান সম্পন্ন</span>',
            'rejected' => '<span class="badge bg-danger text-white">বাতিল (Rejected)</span>',
            default => '<span class="badge bg-secondary">' . ucfirst((string) $this->status) . '</span>',
        };
    }
}
