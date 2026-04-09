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
        Schema::create('attribute_options', function (Blueprint $table) {
    $table->id();
    // Relación con el atributo padre
    $table->foreignId('attribute_id')->constrained()->onDelete('cascade');
    $table->string('value'); // Ej: "Queso", "Grande", "Rojo"
    $table->decimal('additional_price', 10, 2)->default(0); // Por si el extra suma al costo
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attribute_options');
    }
};
