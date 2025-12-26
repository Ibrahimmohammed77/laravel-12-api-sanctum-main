<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    use HasFactory;

    /**
     * الحقول التي يمكن تعبئتها بشكل جماعي
     *
     * @var array<string>
     */
    protected $fillable = [
        'name',
        'code',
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
     * علاقة many-to-many مع نموذج Role
     */
    public function roles()
    {
        return $this->belongsToMany(Role::class, 'role_permission')
                    ->withPivot('is_active')
                    ->withTimestamps();
    }

    /**
     * نطاق الاستعلام للعناصر النشطة فقط
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * نطاق الاستعلام للعناصر غير النشطة
     */
    public function scopeInactive($query)
    {
        return $query->where('is_active', false);
    }

    /**
     * نطاق الاستعلام للبحث بالاسم أو الكود
     */
    public function scopeSearch($query, $term)
    {
        return $query->where('name', 'like', "%{$term}%")
                     ->orWhere('code', 'like', "%{$term}%");
    }

    /**
     * التحقق من أن الكود فريد (يمكن استخدامه في القواعد المخصصة)
     */
    public static function isCodeUnique($code, $ignoreId = null)
    {
        $query = self::where('code', $code);
        if ($ignoreId) {
            $query->where('id', '!=', $ignoreId);
        }
        return !$query->exists();
    }

    /**
     * الحصول على جميع الصلاحيات النشطة مع الأدوار المرتبطة
     */
    public static function getAllActiveWithRoles()
    {
        return self::with(['roles' => function ($query) {
            $query->where('is_active', true);
        }])->active()->get();
    }
}
