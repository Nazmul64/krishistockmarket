<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeamMember extends Model
{
    use HasFactory;

    protected $table = 'team_members';

    protected $fillable = [
        'name',
        'name_bn',
        'designation',
        'role_type',
        'photo',
        'phone',
        'email',
        'bio',
        'order_num',
        'is_active',
    ];

    protected $casts = [
        'order_num' => 'integer',
        'is_active' => 'boolean',
    ];

    public const ROLE_LABELS = [
        'ceo'      => 'সিইও (CEO)',
        'md'       => 'ব্যবস্থাপনা পরিচালক (MD)',
        'manager'  => 'ম্যানেজার (Manager)',
        'salesman' => 'সেলসম্যান (Salesman)',
        'officer'  => 'কর্মকর্তা (Officer)',
        'staff'    => 'টিম মেম্বার (Staff)',
    ];

    public function getRoleLabelAttribute(): string
    {
        return self::ROLE_LABELS[$this->role_type] ?? ucfirst((string) $this->role_type);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('order_num', 'asc')->orderBy('id', 'asc');
    }
}
