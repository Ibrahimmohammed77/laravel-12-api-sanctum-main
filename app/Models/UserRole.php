<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserRole extends Model
{
    use HasFactory;

    protected $table = 'user_roles';

    protected $fillable = [
        'user_id',
        'role_id',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * علاقة مع المستخدم
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * علاقة مع الدور
     */
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    /**
     * نطاق الاستعلام للسجلات النشطة
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * تفعيل العلاقة بين المستخدم والدور
     */
    public function activate()
    {
        $this->update(['is_active' => true]);
        return $this;
    }

    /**
     * تعطيل العلاقة بين المستخدم والدور
     */
    public function deactivate()
    {
        $this->update(['is_active' => false]);
        return $this;
    }

    /**
     * الحصول على جميع أدوار المستخدم النشطة
     */
    public static function getActiveRolesForUser($userId)
    {
        return self::with('role')
                    ->where('user_id', $userId)
                    ->active()
                    ->get()
                    ->pluck('role');
    }

    /**
     * الحصول على جميع المستخدمين الذين لديهم دور معين
     */
    public static function getUsersWithRole($roleId)
    {
        return self::with('user')
                    ->where('role_id', $roleId)
                    ->active()
                    ->get()
                    ->pluck('user');
    }
}
