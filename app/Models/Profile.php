<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    use HasFactory;

    /**
     * الحقول التي يمكن تعبئتها بشكل جماعي
     *
     * @var array<string>
     */
    protected $fillable = [
        'user_id',
        'first_name',
        'last_name',
        'phone',
        'avatar',
        'birth_date',
        'gender',
        'country',
        'city',
        'address',
    ];

    /**
     * التحويل التلقائي لأنواع البيانات
     *
     * @var array
     */
    protected $casts = [
        'birth_date' => 'date',
    ];

    /**
     * العلاقة مع المستخدم (one-to-one)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * الحصول على الاسم الكامل (الاسم الأول + الاسم الأخير)
     */
    public function getFullNameAttribute()
    {
        return trim($this->first_name . ' ' . $this->last_name);
    }

    /**
     * الحصول على العمر (إذا كان تاريخ الميلاد موجوداً)
     */
    public function getAgeAttribute()
    {
        if (!$this->birth_date) {
            return null;
        }

        $age = Carbon::parse($this->birth_date)->diff(now())->y;

        return $age;
    }

    /**
     * الحصول على الموقع الكامل (البلد + المدينة)
     */
    public function getFullLocationAttribute()
    {
        $locationParts = [];

        if ($this->city) {
            $locationParts[] = $this->city;
        }

        if ($this->country) {
            $locationParts[] = $this->country;
        }

        return implode(', ', $locationParts);
    }

    /**
     * الحصول على عنوان الصورة الرمزية (avatar) أو صورة افتراضية
     */
    public function getAvatarUrlAttribute()
    {
        if ($this->avatar) {
            // يمكنك تعديل هذا بناءً على كيفية تخزين الصور في نظامك
            return asset('storage/' . $this->avatar);
        }

        // صورة افتراضية بناءً على الجنس أو صورة افتراضية عامة
        $defaultAvatar = $this->gender == 'female'
            ? 'default-female-avatar.png'
            : 'default-male-avatar.png';

        return asset('images/' . $defaultAvatar);
    }

    /**
     * نطاق الاستعلام للبحث في الملفات الشخصية
     */
    public function scopeSearch($query, $term)
    {
        return $query->where('first_name', 'like', "%{$term}%")
            ->orWhere('last_name', 'like', "%{$term}%")
            ->orWhere('phone', 'like', "%{$term}%")
            ->orWhereHas('user', function ($q) use ($term) {
                $q->where('email', 'like', "%{$term}%")
                    ->orWhere('name', 'like', "%{$term}%");
            });
    }

    /**
     * نطاق الاستعلام للترشيح حسب الجنس
     */
    public function scopeGender($query, $gender)
    {
        return $query->where('gender', $gender);
    }

    /**
     * نطاق الاستعلام للترشيح حسب البلد
     */
    public function scopeCountry($query, $country)
    {
        return $query->where('country', $country);
    }

    /**
     * نطاق الاستعلام للترشيح حسب المدينة
     */
    public function scopeCity($query, $city)
    {
        return $query->where('city', $city);
    }

    /**
     * تحديث البيانات الشخصية
     */
    public function updateProfile(array $data)
    {
        return $this->update($data);
    }

    /**
     * إنشاء أو تحديث الملف الشخصي للمستخدم
     */
    public static function updateOrCreateForUser($userId, array $data)
    {
        return self::updateOrCreate(
            ['user_id' => $userId],
            $data
        );
    }

    /**
     * الحصول على الملف الشخصي للمستخدم
     */
    public static function getByUserId($userId)
    {
        return self::where('user_id', $userId)->first();
    }

    /**
     * الحصول على جميع الملفات الشخصية في بلد معين
     */
    public static function getAllInCountry($country)
    {
        return self::where('country', $country)->get();
    }

    /**
     * الحصول على جميع الملفات الشخصية في مدينة معينة
     */
    public static function getAllInCity($city)
    {
        return self::where('city', $city)->get();
    }

    /**
     * التحقق مما إذا كان الملف الشخصي مكتملاً
     * (يمكن تعريف "مكتمل" بناءً على متطلبات تطبيقك)
     */
    public function isComplete()
    {
        $requiredFields = ['first_name', 'last_name', 'phone'];

        foreach ($requiredFields as $field) {
            if (empty($this->{$field})) {
                return false;
            }
        }

        return true;
    }
}
