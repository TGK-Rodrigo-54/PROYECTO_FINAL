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
    $table->string('name');
    $table->string('dosage');
    $table->string('frequency');
    $table->string('duration');
    $table->foreignId('treatment_id')->constrained()->onDelete('cascade');
    $table->string('supplier'); // Traducido de Proveedor
    $table->string('side_effects'); // Traducido de Efectos secundarios
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medicines');
    }
};
