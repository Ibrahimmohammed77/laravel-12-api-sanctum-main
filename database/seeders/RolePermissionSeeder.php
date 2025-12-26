<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use App\Models\Permission;
use App\Models\Profile;
use App\Models\SystemSetting;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // إنشاء إعدادات النظام
        SystemSetting::createDefaultSettings();

        // إنشاء الصلاحيات
        $permissions = [
            ['name' => 'عرض لوحة التحكم', 'code' => 'view_dashboard'],
            ['name' => 'عرض المستخدمين', 'code' => 'view_users'],
            ['name' => 'إدارة المستخدمين', 'code' => 'manage_users'],
            ['name' => 'عرض الأدوار', 'code' => 'view_roles'],
            ['name' => 'إدارة الأدوار', 'code' => 'manage_roles'],
            ['name' => 'عرض الصلاحيات', 'code' => 'view_permissions'],
            ['name' => 'إدارة الصلاحيات', 'code' => 'manage_permissions'],
            ['name' => 'عرض الإعدادات', 'code' => 'view_settings'],
            ['name' => 'تعديل الإعدادات', 'code' => 'edit_settings'],
        ];

        foreach ($permissions as $permission) {
            Permission::create($permission);
        }

        // إنشاء الأدوار
        $adminRole = Role::create(['name' => 'مدير', 'is_active' => true]);
        $userRole = Role::create(['name' => 'مستخدم', 'is_active' => true]);

        // إرفاق الصلاحيات للأدوار
        $allPermissions = Permission::all();
        $adminRole->syncPermissions($allPermissions->pluck('id')->toArray());

        $userPermissions = Permission::whereIn('code', ['view_dashboard'])->get();
        $userRole->syncPermissions($userPermissions->pluck('id')->toArray());

        // إنشاء مستخدم مدير
        $adminUser = User::create([
            'name' => 'مدير النظام',
            'email' => 'admin@example.com',
            'password' => bcrypt('password123'),
            'is_active' => true,
        ]);

        $adminUser->syncRoles([$adminRole->id]);

        // إنشاء ملف شخصي للمدير
        $adminUser->updateProfile([
            'first_name' => 'مدير',
            'last_name' => 'النظام',
            'phone' => '+967777888999',
            'gender' => 'male',
            'country' => 'اليمن',
            'city' => 'صنعاء',
        ]);
    }
}
