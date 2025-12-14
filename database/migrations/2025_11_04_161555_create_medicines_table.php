    <?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('medicines', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);   // T5: Nomi (majburiy va takrorlanmas)
            $table->string('manufacturer', 100);         // Ishlab chiqaruvchi
            $table->decimal('price', 8, 2);                   // T5: Narxi (8 ta raqam, 2 tasi kasr)
            $table->date('expiration_date')-> nullable();         // T5: Yaroqlilik muddati (sana turi)
            $table->text('description')-> nullable();           // T5: Tavsif
            $table->timestamps(); // created_at va updated_at ustunlari
        });
    }

    /**
     * jadvalni ochiradi   down metodi
     */
    public function down(): void
    {
        Schema::dropIfExists('medicines');
    }
};
