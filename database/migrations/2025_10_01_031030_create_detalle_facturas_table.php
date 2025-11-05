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
        Schema::create('detallefacturas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('factura_id')->constrained(); 
            $table->foreignId('producto_id')->constrained(); 
            $table->decimal('subtotal', 15, 2)->nullable();
            $table->integer('cantidad');
            $table->string('registradopor');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detallefacturas');
    }
};
