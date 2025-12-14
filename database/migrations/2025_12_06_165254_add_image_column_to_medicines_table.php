<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Migrationni ishga tushirish (yangilik qo'shish)
     */
    public function up(): void
    {
        Schema::table('medicines', function (Blueprint $table) {
            // 'image' ustunini qo'shamiz. Rasm yuklash ixtiyoriy bo'lgani uchun nullable() ishlatiladi.
            $table->string('image')->nullable()->after('description');
        });
    }

    /**
     * Migrationni bekor qilish (yangilikni o'chirish)
     */
    public function down(): void
    {
        Schema::table('medicines', function (Blueprint $table) {
            // 'image' ustunini qaytarib o'chirish
            $table->dropColumn('image');
        });
    }
};