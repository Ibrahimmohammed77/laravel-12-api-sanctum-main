<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RolePermission extends Model
{
    use HasFactory;

    protected $table = 'permission_roles';

    protected $fillable = [
        'role_id',
        'permission_id',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * علاقة مع الدور
     */
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    /**
     * علاقة مع الصلاحية
     */
    public function permission()
    {
        return $this->belongsTo(Permission::class);
    }

    /**
     * نطاق الاستعلام للسجلات النشطة
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * تفعيل العلاقة بين الدور والصلاحية
     */
    public function activate()
    {
        $this->update(['is_active' => true]);
        return $this;
    }

    /**
     * تعطيل العلاقة بين الدور والصلاحية
     */
    public function deactivate()
    {
        $this->update(['is_active' => false]);
        return $this;
    }
}
