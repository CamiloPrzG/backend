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
        Schema::table('eventos', function (Blueprint $table) {
            $table->dropForeign(['localidad_id']);
            $table->dropColumn('localidad_id');
            $table->string('localidad_texto')->after('mapa_url');
        });

        Schema::dropIfExists('localidades');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::create('localidades', function (Blueprint $table) {
            $table->id();
            $table->string('nombre_localidad');
            $table->string('comuna');
            $table->string('region');
            $table->timestamps();
        });

        Schema::table('eventos', function (Blueprint $table) {
            $table->dropColumn('localidad_texto');
            $table->foreignId('localidad_id')->constrained('localidades')->restrictOnDelete();
        });
    }
};
