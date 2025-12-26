<?php

namespace App\Http\Responses\Api\Auth;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\JsonResponse;
use App\Http\Responses\Api\ApiResponse;

class RedirectResponse
{
    /**
     * تحديد المسار المناسب بناءً على دور المستخدم
     */
    public static function determineRedirectPath(User $user): string
    {
        // تحميل الأدوار النشطة للمستخدم
        $user->load(['roles' => function ($query) {
            $query->where('user_roles.is_active', true);
        }]);

        // إذا لم يكن للمستخدم أي أدوار، نعيد المسار الافتراضي
        if ($user->roles->isEmpty()) {
            return '/dashboard';
        }

        // الحصول على أسماء جميع الأدوار
        $roleNames = $user->roles->pluck('name')->toArray();

        // تحديد المسار بناءً على الأولوية
        if (in_array('مدير', $roleNames) || in_array('admin', $roleNames)) {
            return '/admin/dashboard';
        } elseif (in_array('مشرف', $roleNames) || in_array('supervisor', $roleNames)) {
            return '/supervisor/dashboard';
        } elseif (in_array('مستخدم', $roleNames) || in_array('user', $roleNames)) {
            return '/user/dashboard';
        } elseif (in_array('محرر', $roleNames) || in_array('editor', $roleNames)) {
            return '/editor/dashboard';
        }

        // المسار الافتراضي
        return '/dashboard';
    }

    /**
     * تحديد اسم العرض (view) المناسب
     */
    public static function determineViewName(User $user): string
    {
        $user->load(['roles' => function ($query) {
            $query->where('user_roles.is_active', true);
        }]);

        if ($user->roles->isEmpty()) {
            return 'dashboard';
        }

        $roleNames = $user->roles->pluck('name')->toArray();

        if (in_array('مدير', $roleNames) || in_array('admin', $roleNames)) {
            return 'admin.dashboard';
        } elseif (in_array('مشرف', $roleNames) || in_array('supervisor', $roleNames)) {
            return 'supervisor.dashboard';
        } elseif (in_array('مستخدم', $roleNames) || in_array('user', $roleNames)) {
            return 'user.dashboard';
        }

        return 'dashboard';
    }

    /**
     * إرجاع بيانات التوجيه
     */
    public static function getRedirectData(User $user): array
    {
        return [
            'redirect_to' => self::determineRedirectPath($user),
            'view_name' => self::determineViewName($user),
            'role_based_redirect' => true,
            'user_roles' => $user->roles->pluck('name')
        ];
    }

    /**
     * إضافة بيانات التوجيه إلى استجابة التسجيل
     */
    public static function addRedirectToRegistration(User $user, array $responseData): array
    {
        $redirectData = self::getRedirectData($user);
        return array_merge($responseData, ['redirect' => $redirectData]);
    }

    /**
     * إضافة بيانات التوجيه إلى استجابة تسجيل الدخول
     */
    public static function addRedirectToLogin(User $user, array $responseData): array
    {
        $redirectData = self::getRedirectData($user);
        return array_merge($responseData, ['redirect' => $redirectData]);
    }
}
