<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AppNotification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'target_role',
        'title',
        'message',
        'type',
        'link',
        'is_read',
        'data',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'data' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Helper to dispatch notification easily.
     */
    public static function createNotification($title, $message, $targetRole = null, $userId = null, $link = null, $type = 'info', $data = null)
    {
        return self::create([
            'user_id'     => $userId,
            'target_role' => $targetRole,
            'title'       => $title,
            'message'     => $message,
            'type'        => $type,
            'link'        => $link,
            'is_read'     => false,
            'data'        => $data,
        ]);
    }

    /**
     * Scope for a specific user based on their ID and Role.
     */
    public function scopeForUser($query, $user)
    {
        if (!$user) {
            return $query->whereRaw('1 = 0');
        }

        $roles = [$user->role];
        if (in_array($user->role, ['super_admin', 'admin'])) {
            $roles = array_unique(array_merge($roles, ['admin', 'super_admin']));
        }
        if (in_array($user->role, ['agent', 'employee'])) {
            $roles = array_unique(array_merge($roles, ['agent', 'employee']));
        }

        return $query->where(function ($q) use ($user, $roles) {
            $q->where('user_id', $user->id)
              ->orWhereIn('target_role', $roles);
        });
    }
}
