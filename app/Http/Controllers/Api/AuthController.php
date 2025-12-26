<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

// Requests
use App\Http\Requests\Api\Auth\LoginRequest;
use App\Http\Requests\Api\Auth\RegisterRequest;
use App\Http\Requests\Api\Auth\UpdateProfileRequest;
use App\Http\Requests\Api\Auth\ChangePasswordRequest;

// Responses
use App\Http\Responses\Api\Auth\LoginResponse;
use App\Http\Responses\Api\Auth\UserResponse;
use App\Http\Responses\Api\ApiResponse;

class AuthController extends Controller
{
    /**
     * تسجيل الدخول
     */
    public function login(LoginRequest $request)
    {
        try {
            $user = User::where('email', $request->email)->first();

            // التحقق من كلمة المرور
            if (!$user || !Hash::check($request->password, $user->password)) {
                return LoginResponse::invalidCredentials();
            }

            // التحقق من حالة الحساب
            if (!$user->is_active) {
                return LoginResponse::inactiveAccount();
            }

            // إنشاء التوكن
            $token = $user->createToken('auth_token')->plainTextToken;

            return LoginResponse::success($user, $token);

        } catch (\Exception $e) {
            return ApiResponse::serverError('حدث خطأ غير متوقع', $e);
        }
    }

    /**
     * تسجيل الخروج
     */
    public function logout(Request $request)
    {
        try {
            $request->user()->currentAccessToken()->delete();
            return UserResponse::loggedOut();

        } catch (\Exception $e) {
            return ApiResponse::serverError('حدث خطأ أثناء تسجيل الخروج', $e);
        }
    }

    /**
     * الحصول على بيانات المستخدم الحالي
     */
    public function me(Request $request)
    {
        try {
            return UserResponse::me($request->user());

        } catch (\Exception $e) {
            return ApiResponse::serverError('حدث خطأ غير متوقع', $e);
        }
    }

    /**
     * تسجيل مستخدم جديد
     */
    public function register(RegisterRequest $request)
    {
        try {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'is_active' => true,
            ]);

            // إنشاء الملف الشخصي
            if ($request->has('phone')) {
                $user->updateProfile([
                    'phone' => $request->phone,
                    'first_name' => $request->name,
                ]);
            }

            // إرفاق دور افتراضي
            $defaultRole = \App\Models\Role::where('name', 'user')->first();
            if ($defaultRole) {
                $user->attachRole($defaultRole->id);
            }

            // إنشاء توكن تلقائي
            $token = $user->createToken('auth_token')->plainTextToken;

            return UserResponse::registered($user, $token);

        } catch (\Exception $e) {
            return ApiResponse::serverError('حدث خطأ غير متوقع', $e);
        }
    }

    /**
     * تحديث الملف الشخصي
     */
    public function updateProfile(UpdateProfileRequest $request)
    {
        try {
            $user = $request->user();
            $user->updateProfile($request->validated());

            return UserResponse::profileUpdated($user->profile()->first());

        } catch (\Exception $e) {
            return ApiResponse::serverError('حدث خطأ غير متوقع', $e);
        }
    }

    /**
     * تغيير كلمة المرور
     */
    public function changePassword(ChangePasswordRequest $request)
    {
        try {
            $user = $request->user();

            // التحقق من كلمة المرور الحالية
            if (!Hash::check($request->current_password, $user->password)) {
                return ApiResponse::error('كلمة المرور الحالية غير صحيحة', null, 422);
            }

            // تحديث كلمة المرور
            $user->update([
                'password' => Hash::make($request->new_password)
            ]);

            return UserResponse::passwordChanged();

        } catch (\Exception $e) {
            return ApiResponse::serverError('حدث خطأ غير متوقع', $e);
        }
    }

    /**
     * تجديد التوكن
     */
    public function refreshToken(Request $request)
    {
        try {
            $user = $request->user();

            // حذف التوكن الحالي
            $request->user()->currentAccessToken()->delete();

            // إنشاء توكن جديد
            $token = $user->createToken('auth_token')->plainTextToken;

            return UserResponse::tokenRefreshed($token);

        } catch (\Exception $e) {
            return ApiResponse::serverError('حدث خطأ غير متوقع', $e);
        }
    }

    
}
