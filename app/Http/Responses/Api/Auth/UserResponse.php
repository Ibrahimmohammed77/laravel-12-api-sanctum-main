<?php

namespace App\Http\Responses\Api\Auth;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use App\Http\Responses\Api\ApiResponse;

class UserResponse
{
    /**
     * Format user data with relationships.
     */
    public static function formatUser(User $user): array
    {
        $user->load([
            'profile',
            'roles' => function ($query) {
                $query->where('user_roles.is_active', true);
            },
            'roles.permissions' => function ($query) {
                $query->where('permission_roles.is_active', true);
            }
        ]);

        $permissions = $user->roles->flatMap(function ($role) {
            return $role->permissions;
        })->unique('id')->pluck('code');

        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'is_active' => $user->is_active,
            'email_verified_at' => $user->email_verified_at,
            'full_name' => $user->full_name,
            'phone' => $user->phone,
            'avatar_url' => $user->avatar_url,
            'profile' => $user->profile,
            'roles' => $user->roles->map(function ($role) {
                return [
                    'id' => $role->id,
                    'name' => $role->name,
                    'is_active' => $role->pivot->is_active,
                ];
            }),
            'permissions' => $permissions,
            'created_at' => $user->created_at,
            'updated_at' => $user->updated_at,
        ];
    }

    /**
     * Return user data response.
     */
    public static function me(User $user): JsonResponse
    {
        $data = ['user' => self::formatUser($user)];

        // إضافة بيانات التوجيه
        $data = RedirectResponse::addRedirectToLogin($user, $data);

        return ApiResponse::success('تمت العملية بنجاح', $data);
    }

    /**
     * Return user registered response.
     */
    public static function registered(User $user, string $token): JsonResponse
    {
        $data = [
            'token' => $token,
            'token_type' => 'Bearer',
            'user' => self::formatUser($user),
        ];

        // إضافة بيانات التوجيه بناءً على الدور
        $data = RedirectResponse::addRedirectToRegistration($user, $data);

        return ApiResponse::success('تم التسجيل بنجاح', $data, 201);
    }

    /**
     * Return profile updated response.
     */
    public static function profileUpdated($profile): JsonResponse
    {
        return ApiResponse::success('تم تحديث الملف الشخصي بنجاح', ['profile' => $profile]);
    }

    /**
     * Return password changed response.
     */
    public static function passwordChanged(): JsonResponse
    {
        return ApiResponse::success('تم تغيير كلمة المرور بنجاح');
    }

    /**
     * Return token refreshed response.
     */
    public static function tokenRefreshed(string $token): JsonResponse
    {
        $data = [
            'token' => $token,
            'token_type' => 'Bearer',
        ];

        return ApiResponse::success('تم تجديد التوكن بنجاح', $data);
    }

    /**
     * Return logout response.
     */
    public static function loggedOut(): JsonResponse
    {
        return ApiResponse::success('تم تسجيل الخروج بنجاح');
    }
}
