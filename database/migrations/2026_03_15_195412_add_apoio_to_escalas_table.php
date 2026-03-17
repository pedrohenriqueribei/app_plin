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
        Schema::table('escalas', function (Blueprint $table) {
            //adicionar professor de apoio
            $table->unsignedBigInteger('professor_apoio')->nullable()->after('professor_id'); 
            $table->foreign('professor_apoio')
                  ->references('id')
                  ->on('professores')
                  ->onDelete('set null'); 
        });

        Schema::table('escala_eventos', function (Blueprint $table) {
            //adicionar professor de apoio
            $table->unsignedBigInteger('professor_apoio')->nullable()->after('professor_id'); 
            $table->foreign('professor_apoio')
                  ->references('id')
                  ->on('professores')
                  ->onDelete('set null'); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('escalas', function (Blueprint $table) {
            $table->dropForeign(['professor_apoio']);
            $table->dropColumn('professor_apoio');
        });

        Schema::table('escala_eventos', function (Blueprint $table) {
            $table->dropForeign(['professor_apoio']);
            $table->dropColumn('professor_apoio');
        });

    }
};
