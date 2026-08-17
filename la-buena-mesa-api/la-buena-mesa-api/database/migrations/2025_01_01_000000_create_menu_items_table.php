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
        Schema::create('menu_items', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->decimal('price', 8, 2);

            // Categoría del platillo. Se mantiene como string validado (enum a
            // nivel de aplicación) para facilitar la evolución del negocio
            // sin migraciones adicionales cuando se agreguen nuevas categorías.
            $table->string('category');

            $table->boolean('is_available')->default(true);
            $table->string('image_url')->nullable();

            // Pensado para la futura expansión a múltiples sucursales.
            $table->unsignedInteger('branch_id')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index('category');
            $table->index('is_available');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menu_items');
    }
};
