<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('system_settings', function (Blueprint $table) {
            $table->id();

            // الإعدادات العامة
            $table->string('site_name');
            $table->string('site_title');
            $table->text('site_description')->nullable();
            $table->string('site_keywords')->nullable();
            $table->string('site_logo')->nullable();
            $table->string('site_favicon')->nullable();

            // إعدادات الاتصال
            $table->string('contact_email');
            $table->string('support_email')->nullable();
            $table->string('contact_phone')->nullable();
            $table->string('whatsapp_number')->nullable();

            // معلومات النظام
            $table->string('version')->default('1.0.0');
            $table->boolean('maintenance_mode')->default(false);

            // معلومات التسجيل
              $table->timestamps();

             });


    }

    public function down(): void
    {
        Schema::dropIfExists('system_settings');
    }
};
