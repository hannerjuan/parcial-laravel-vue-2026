<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {
            // 4.1.1. Llave foránea que apunta a la tabla categorias
            $table->foreignId('categoria_id')->constrained('categorias')->onDelete('cascade');
            
            // 4.1.2. Código de barras (String sin valor por defecto)
            $table->string('codigo_barras'); 
        });
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            // Revertir los cambios si hacemos un rollback
            $table->dropForeign(['categoria_id']);
            $table->dropColumn('categoria_id');
            $table->dropColumn('codigo_barras');
        });
    }
};