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
        Schema::create('detalle_apartados', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';
            $table->id();
            $table->unsignedBigInteger('apartado_id');
            $table->unsignedBigInteger('articulo_id');
            $table->date('fecha_entrega_real')->nullable();
            $table->string('observaciones')->nullable();
            $table->foreign('apartado_id')
                ->references('id')
                ->on('apartados')
                ->onUpdate('cascade')
                ->onDelete('cascade');
            $table->foreign('articulo_id')
                ->references('id')
                ->on('articulos')
                ->onUpdate('cascade')
                ->onDelete('restrict');
            $table->unique(['apartado_id', 'articulo_id']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detalle_apartados');
    }
};
