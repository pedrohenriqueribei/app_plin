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
        Schema::table('professores', function (Blueprint $table) {
            //
            $table->enum('sexo', ['M', 'F'])->comment('M = Masculino, F = Feminino')->nullable()->after('estado_civil');
        });

        Schema::table('coordenadores', function (Blueprint $table) {
            //
            $table->enum('sexo', ['M', 'F'])->comment('M = Masculino, F = Feminino')->nullable()->after('estado_civil');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('professores', function (Blueprint $table) {
            //
            $table->dropColumn('sexo');
        });

        Schema::table('coordenadores', function (Blueprint $table) {
            //
            $table->dropColumn('sexo');
        });
    }
};
