# Auth API Collection - Laravel Sanctum

مجموعة API كاملة للمصادقة وإدارة المستخدمين باستخدام Laravel Sanctum.

## 📋 المتطلبات
- Postman أو أداة مشابهة
- Laravel مع Sanctum مُثبت
- خادم يعمل على `http://localhost:8000`

## 🔧 الإعداد
1. استورد المجموعة إلى Postman
2. عيّن المتغيرات:
   - `base_url`: `http://localhost:8000`
   - `token`: (سيتم تعبئته تلقائياً بعد تسجيل الدخول)

## 🔐 نقاط النهاية

### 🔓 الطرق العامة (Public Routes)
| الطريقة | المسار | الوصف | الـ Controller |
|---------|--------|-------|---------------|
| POST | `/api/login` | تسجيل الدخول | `AuthController@login` |
| POST | `/api/register` | إنشاء حساب جديد | `AuthController@register` |

### 🔒 الطرق المحمية (Protected Routes - Sanctum)
| الطريقة | المسار | الوصف | الـ Controller |
|---------|--------|-------|---------------|
| POST | `/api/logout` | تسجيل الخروج | `AuthController@logout` |
| GET | `/api/me` | بيانات المستخدم الحالي | `AuthController@me` |
| POST | `/api/refresh-token` | تجديد الرمز | `AuthController@refreshToken` |
| POST | `/api/profile/update` | تحديث الملف الشخصي | `AuthController@updateProfile` |
| POST | `/api/change-password` | تغيير كلمة المرور | `AuthController@changePassword` |

## 🚀 سير العمل
1. **التسجيل** ← `POST /api/register`
2. **تسجيل الدخول** ← `POST /api/login` (يحفظ `token` تلقائياً)
3. **الوصول للبيانات** ← استخدام الـ APIs المحمية مع `Authorization: Bearer {{token}}`
4. **إدارة الجلسة** ← `POST /api/logout` لإنهاء الجلسة

## 📁 هيكل التوجيهات (Routes Structure)

```php
// Public routes (بدون مصادقة)
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

// Protected routes with Sanctum (تتطلب مصادقة)
Route::middleware('auth:sanctum')->group(function () {
    // Authentication
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/refresh-token', [AuthController::class, 'refreshToken']);
    
    // Profile Management
    Route::post('/profile/update', [AuthController::class, 'updateProfile']);
    Route::post('/change-password', [AuthController::class, 'changePassword']);
    
    // يمكن إضافة طرق أخرى محمية هنا
});
```

## ⚠️ استكشاف الأخطاء
- **401 Unauthorized**: تأكد من:
  - صحة `token` وصيغته: `Bearer {{token}}`
  - وجود رأس `Authorization`
  - أن الرمز غير منتهي الصلاحية
- **404 Not Found**: تحقق من:
  - صحة `base_url`
  - تشغيل خادم Laravel
- **419 CSRF Token**: تأكد من استخدام Sanctum بشكل صحيح
- **422 Validation Error**: تأكد من صحة البيانات المرسلة

## 🔐 معلومات المصادقة
- تستخدم المجموعة **Laravel Sanctum** للمصادقة
- جميع الطرق المحمية تتطلب `auth:sanctum` middleware
- رمز المصادقة يُرسل في رأس الطلب: `Authorization: Bearer {token}`

## 💡 نصائح للاستخدام
1. بعد تسجيل الدخول الناجح، احفظ `token` في متغير Postman
2. استخدم `POST /api/refresh-token` لتجديد الرمز قبل انتهاء صلاحيته
3. استخدم `POST /api/logout` لإنهاء الجلسة بشكل آمن
4. يمكن توسيع المجموعة بإضافة طرق محمية أخرى داخل مجموعة `auth:sanctum`
