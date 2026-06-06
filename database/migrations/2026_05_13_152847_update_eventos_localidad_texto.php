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
            if (Schema::hasColumn('eventos', 'localidad_id')) {
                $table->dropForeign(['localidad_id']);
                $table->dropColumn('localidad_id');
            }

            if (!Schema::hasColumn('eventos', 'localidad_texto')) {
                $table->string('localidad_texto')->after('mapa_url');
            }
        });

        Schema::dropIfExists('localidades');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasTable('localidades')) {
            Schema::create('localidades', function (Blueprint $table) {
                $table->id();
                $table->string('nombre_localidad');
                $table->string('comuna');
                $table->string('region');
                $table->timestamps();
            });
        }

        Schema::table('eventos', function (Blueprint $table) {
            if (Schema::hasColumn('eventos', 'localidad_texto')) {
                $table->dropColumn('localidad_texto');
            }

            if (!Schema::hasColumn('eventos', 'localidad_id')) {
                $table->foreignId('localidad_id')->constrained('localidades')->restrictOnDelete();
            }
        });
    }
};
