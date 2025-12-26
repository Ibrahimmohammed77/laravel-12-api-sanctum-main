<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;

    /**
     * الحقول التي يمكن تعبئتها بشكل جماعي
     *
     * @var array<string>
     */
    protected $fillable = [
        'name',
        'is_active',
    ];

    /**
     * القيم الافتراضية للنموذج
     *
     * @var array
     */
    protected $attributes = [
        'is_active' => true,
    ];

    /**
     * التحويل التلقائي لأنواع البيانات
     *
     * @var array
     */
    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * علاقة مع المستخدمين (إذا كان لديك جدول users)
     */
    public function users()
    {
        return $this->hasMany(User::class);
    }

     /**
     * الحصول على المستخدمين النشطين فقط
     */
    public function activeUsers()
    {
        return $this->users()->wherePivot('is_active', true);
    }

    /**
     * علاقة many-to-many مع الصلاحيات
     */
    public function permissions()
    {
        return $this->belongsToMany(Permission::class, 'permission_roles')
            ->withPivot('is_active')
            ->withTimestamps();
    }
    /**
     * الحصول على الصلاحيات النشطة فقط
     */
    public function activePermissions()
    {
        return $this->permissions()->wherePivot('is_active', true);
    }

    /**
     * إرفاق صلاحية للدور
     */
    public function attachPermission($permissionId, $isActive = true)
    {
        return $this->permissions()->attach($permissionId, ['is_active' => $isActive]);
    }

    /**
     * فك إرفاق صلاحية من الدور
     */
    public function detachPermission($permissionId)
    {
        return $this->permissions()->detach($permissionId);
    }

    /**
     * مزامنة الصلاحيات مع الدور
     */
    public function syncPermissions($permissionIds)
    {
        $permissions = [];
        foreach ($permissionIds as $id) {
            $permissions[$id] = ['is_active' => true];
        }
        return $this->permissions()->sync($permissions);
    }


    /**
     * التحقق مما إذا كان الدور يحتوي على صلاحية معينة
     */
    public function hasPermission($permissionCode)
    {
        return $this->activePermissions()
            ->where('code', $permissionCode)
            ->exists();
    }
    /**
     * نطاق الاستعلام للعناصر النشطة فقط
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * نطاق الاستبحث للعناصر غير النشطة
     */
    public function scopeInactive($query)
    {
        return $query->where('is_active', false);
    }
}
