<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SystemSetting extends Model
{
    use HasFactory;

    /**
     * اسم الجدول المرتبط بالنموذج
     *
     * @var string
     */
    protected $table = 'system_settings';

    /**
     * الحقول التي يمكن تعبئتها بشكل جماعي
     *
     * @var array<string>
     */
    protected $fillable = [
        'site_name',
        'site_title',
        'site_description',
        'site_keywords',
        'site_logo',
        'site_favicon',
        'contact_email',
        'support_email',
        'contact_phone',
        'whatsapp_number',
        'version',
        'maintenance_mode',
    ];

    /**
     * القيم الافتراضية للنموذج
     *
     * @var array
     */
    protected $attributes = [
        'version' => '1.0.0',
        'maintenance_mode' => false,
    ];

    /**
     * التحويل التلقائي لأنواع البيانات
     *
     * @var array
     */
    protected $casts = [
        'maintenance_mode' => 'boolean',
        'site_keywords' => 'array',
    ];

    /**
     * الحصول على الإعدادات الحالية للنظام
     * إذا لم تكن موجودة، يتم إنشاء إعدادات افتراضية
     *
     * @return SystemSetting
     */
    public static function getSettings()
    {
        $settings = self::first();

        if (!$settings) {
            $settings = self::createDefaultSettings();
        }

        return $settings;
    }

    /**
     * إنشاء إعدادات افتراضية للنظام
     *
     * @return SystemSetting
     */
    public static function createDefaultSettings()
    {
        return self::create([
            'site_name' => config('app.name', 'نظام إدارة'),
            'site_title' => config('app.name', 'نظام إدارة'),
            'site_description' => 'وصف الموقع الإلكتروني',
            'site_keywords' => ['نظام', 'إدارة', 'لارافيل'],
            'contact_email' => config('mail.from.address', 'admin@example.com'),
            'support_email' => 'support@example.com',
            'contact_phone' => '+966500000000',
            'whatsapp_number' => '+966500000000',
        ]);
    }

    /**
     * تحديث إعدادات النظام
     *
     * @param array $data
     * @return bool
     */
    public static function updateSettings(array $data)
    {
        $settings = self::getSettings();
        return $settings->update($data);
    }

    /**
     * التحقق مما إذا كان النظام في وضع الصيانة
     *
     * @return bool
     */
    public static function isMaintenanceMode()
    {
        return self::getSettings()->maintenance_mode;
    }

    /**
     * تفعيل وضع الصيانة
     *
     * @return bool
     */
    public static function enableMaintenanceMode()
    {
        return self::updateSettings(['maintenance_mode' => true]);
    }

    /**
     * تعطيل وضع الصيانة
     *
     * @return bool
     */
    public static function disableMaintenanceMode()
    {
        return self::updateSettings(['maintenance_mode' => false]);
    }

    /**
     * الحصول على رابط شعار الموقع
     * إذا لم يكن الشعار محدداً، يتم استخدام شعار افتراضي
     *
     * @return string
     */
    public function getLogoUrlAttribute()
    {
        if ($this->site_logo && file_exists(public_path('storage/' . $this->site_logo))) {
            return asset('storage/' . $this->site_logo);
        }

        return asset('images/logo.png');
    }

    /**
     * الحصول على رابط الأيقونة (favicon)
     * إذا لم تكن الأيقونة محددة، يتم استخدام أيقونة افتراضية
     *
     * @return string
     */
    public function getFaviconUrlAttribute()
    {
        if ($this->site_favicon && file_exists(public_path('storage/' . $this->site_favicon))) {
            return asset('storage/' . $this->site_favicon);
        }

        return asset('images/favicon.ico');
    }

    /**
     * الحصول على الكلمات المفتاحية كمصفوفة
     * إذا كانت الكلمات المفتاحية نصاً، يتم تحويلها إلى مصفوفة
     *
     * @return array
     */
    public function getKeywordsArrayAttribute()
    {
        if (is_array($this->site_keywords)) {
            return $this->site_keywords;
        }

        if (is_string($this->site_keywords)) {
            return array_map('trim', explode(',', $this->site_keywords));
        }

        return [];
    }

    /**
     * الحصول على الكلمات المفتاحية كسلسلة نصية مفصولة بفواصل
     *
     * @return string
     */
    public function getKeywordsStringAttribute()
    {
        if (is_array($this->site_keywords)) {
            return implode(', ', $this->site_keywords);
        }

        return $this->site_keywords ?: '';
    }

    /**
     * الحصول على معلومات الاتصال الأساسية
     *
     * @return array
     */
    public function getContactInfoAttribute()
    {
        return [
            'email' => $this->contact_email,
            'support_email' => $this->support_email,
            'phone' => $this->contact_phone,
            'whatsapp' => $this->whatsapp_number,
        ];
    }

    /**
     * الحصول على معلومات الموقع الأساسية
     *
     * @return array
     */
    public function getSiteInfoAttribute()
    {
        return [
            'name' => $this->site_name,
            'title' => $this->site_title,
            'description' => $this->site_description,
            'keywords' => $this->keywords_array,
            'logo' => $this->logo_url,
            'favicon' => $this->favicon_url,
            'version' => $this->version,
        ];
    }

    /**
     * تحديث إصدار النظام
     *
     * @param string $version
     * @return bool
     */
    public static function updateVersion($version)
    {
        return self::updateSettings(['version' => $version]);
    }

    /**
     * الحصول على الإصدار الحالي للنظام
     *
     * @return string
     */
    public static function getCurrentVersion()
    {
        return self::getSettings()->version;
    }

    /**
     * التحقق مما إذا كان الإصدار أحدث من إصدار معين
     *
     * @param string $version
     * @return bool
     */
    public static function isVersionGreaterThan($version)
    {
        return version_compare(self::getCurrentVersion(), $version, '>');
    }

    /**
     * نطاق الاستعلام للإعدادات النشطة (غير في وضع الصيانة)
     */
    public function scopeActive($query)
    {
        return $query->where('maintenance_mode', false);
    }

    /**
     * نطاق الاستعلام للإعدادات في وضع الصيانة
     */
    public function scopeInMaintenance($query)
    {
        return $query->where('maintenance_mode', true);
    }

    /**
     * حفظ الإعدادات مع التحقق من البيانات
     *
     * @param array $options
     * @return bool
     */
    public function save(array $options = [])
    {
        // تحويل الكلمات المفتاحية من نص إلى مصفوفة إذا كانت نصاً
        if (is_string($this->site_keywords) && !empty($this->site_keywords)) {
            $this->site_keywords = array_map('trim', explode(',', $this->site_keywords));
        }

        return parent::save($options);
    }

    /**
     * التحقق من صحة البيانات قبل الحفظ
     */
    public static function validate($data)
    {
        return validator($data, [
            'site_name' => 'required|string|max:255',
            'site_title' => 'required|string|max:255',
            'site_description' => 'nullable|string|max:500',
            'site_keywords' => 'nullable|string|max:500',
            'site_logo' => 'nullable|string|max:255',
            'site_favicon' => 'nullable|string|max:255',
            'contact_email' => 'required|email|max:255',
            'support_email' => 'nullable|email|max:255',
            'contact_phone' => 'nullable|string|max:20',
            'whatsapp_number' => 'nullable|string|max:20',
            'version' => 'required|string|max:20',
            'maintenance_mode' => 'boolean',
        ]);
    }
}
