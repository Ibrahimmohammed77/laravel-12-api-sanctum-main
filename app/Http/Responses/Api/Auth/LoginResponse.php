<?php

namespace App\Http\Responses\Api\Auth;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use App\Http\Responses\Api\ApiResponse;

class LoginResponse
{
    /**
     * Return a successful login response.
     */
    public static function success(User $user, string $token): JsonResponse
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

        $data = [
            'token' => $token,
            'token_type' => 'Bearer',
            'expires_in' => config('sanctum.expiration', null),
            'user' => [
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
            ]
        ];

        // إضافة بيانات التوجيه بناءً على الدور
        $data = RedirectResponse::addRedirectToLogin($user, $data);

        return ApiResponse::success('تم تسجيل الدخول بنجاح', $data);
    }

    /**
     * Return an invalid credentials response.
     */
    public static function invalidCredentials(): JsonResponse
    {
        return ApiResponse::error('بيانات الاعتماد غير صحيحة', null, 401);
    }

    /**
     * Return an inactive account response.
     */
    public static function inactiveAccount(): JsonResponse
    {
        return ApiResponse::forbidden('حسابك معطل، يرجى التواصل مع الإدارة');
    }
}
