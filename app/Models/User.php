<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens,HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'is_active',
        'password',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
    ];

    protected $attributes = [
        'is_active' => true,
    ];

    /**
     * علاقة many-to-many مع الأدوار
     */
    public function roles()
    {
        return $this->belongsToMany(Role::class, 'user_roles')
            ->withPivot('is_active')
            ->withTimestamps();
    }

    /**
     * الحصول على الأدوار النشطة فقط
     */
    public function activeRoles()
    {
        return $this->roles()->wherePivot('is_active', true);
    }

    /**
     * إرفاق دور للمستخدم
     */
    public function attachRole($roleId, $isActive = true)
    {
        return $this->roles()->attach($roleId, ['is_active' => $isActive]);
    }

    /**
     * فك إرفاق دور من المستخدم
     */
    public function detachRole($roleId)
    {
        return $this->roles()->detach($roleId);
    }

    /**
     * مزامنة الأدوار مع المستخدم
     */
    public function syncRoles($roleIds)
    {
        $roles = [];
        foreach ($roleIds as $id) {
            $roles[$id] = ['is_active' => true];
        }
        return $this->roles()->sync($roles);
    }

    /**
     * التحقق مما إذا كان المستخدم لديه دور معين
     */
    public function hasRole($roleName)
    {
        return $this->activeRoles()
            ->where('name', $roleName)
            ->exists();
    }

    /**
     * التحقق مما إذا كان المستخدم لديه أي من الأدوار المحددة
     */
    public function hasAnyRole($roles)
    {
        return $this->activeRoles()
            ->whereIn('name', (array) $roles)
            ->exists();
    }

    /**
     * التحقق مما إذا كان المستخدم لديه جميع الأدوار المحددة
     */
    public function hasAllRoles($roles)
    {
        $roles = (array) $roles;
        $userRoles = $this->activeRoles()->whereIn('name', $roles)->count();
        return $userRoles === count($roles);
    }

    /**
     * الحصول على جميع الصلاحيات الخاصة بالمستخدم (من خلال أدواره النشطة)
     */
    public function permissions()
    {
        $permissions = collect();

        foreach ($this->activeRoles as $role) {
            foreach ($role->activePermissions as $permission) {
                $permissions->push($permission);
            }
        }

        return $permissions->unique('id');
    }

    /**
     * التحقق مما إذا كان المستخدم لديه صلاحية معينة
     */
    public function hasPermission($permissionCode)
    {
        foreach ($this->activeRoles as $role) {
            if ($role->hasPermission($permissionCode)) {
                return true;
            }
        }
        return false;
    }

    /**
     * التحقق مما إذا كان المستخدم لديه أي من الصلاحيات المحددة
     */
    public function hasAnyPermission($permissions)
    {
        $permissions = (array) $permissions;

        foreach ($this->activeRoles as $role) {
            foreach ($permissions as $permission) {
                if ($role->hasPermission($permission)) {
                    return true;
                }
            }
        }
        return false;
    }

    /**
     * التحقق مما إذا كان المستخدم لديه جميع الصلاحيات المحددة
     */
    public function hasAllPermissions($permissions)
    {
        $permissions = (array) $permissions;
        $hasCount = 0;

        foreach ($permissions as $permission) {
            if ($this->hasPermission($permission)) {
                $hasCount++;
            }
        }

        return $hasCount === count($permissions);
    }

    /**
     * نطاق الاستعلام للمستخدمين النشطين
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * نطاق الاستعلام للمستخدمين غير النشطين
     */
    public function scopeInactive($query)
    {
        return $query->where('is_active', false);
    }

    /**
     * نطاق الاستعلام للبحث في المستخدمين
     */
    public function scopeSearch($query, $term)
    {
        return $query->where('name', 'like', "%{$term}%")
            ->orWhere('email', 'like', "%{$term}%");
    }


    /**
     * العلاقة مع الملف الشخصي (one-to-one)
     */
    public function profile()
    {
        return $this->hasOne(Profile::class);
    }

    /**
     * إنشاء أو تحديث الملف الشخصي للمستخدم
     */
    public function updateProfile(array $data)
    {
        if ($this->profile) {
            return $this->profile->update($data);
        }

        return Profile::create(array_merge($data, ['user_id' => $this->id]));
    }

    /**
     * الحصول على الاسم الكامل من الملف الشخصي أو اسم المستخدم
     */
    public function getFullNameAttribute()
    {
        if ($this->profile && $this->profile->full_name) {
            return $this->profile->full_name;
        }

        return $this->name;
    }

    /**
     * الحصول على رقم الهاتف من الملف الشخصي
     */
    public function getPhoneAttribute()
    {
        return $this->profile ? $this->profile->phone : null;
    }

    /**
     * الحصول على الصورة الرمزية من الملف الشخصي
     */
    public function getAvatarUrlAttribute()
    {
        if ($this->profile) {
            return $this->profile->avatar_url;
        }

        return asset('images/default-avatar.png');
    }
}
