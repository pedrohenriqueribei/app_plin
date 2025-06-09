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
            //
            $table->decimal('taxa_inscricao', 8, 2)->default(0)->after('banner');
            $table->date('dt_inicio_inscricoes')->nullable()->after('taxa_inscricao');
            $table->date('dt_limite_inscricoes')->nullable()->after('dt_inicio_inscricoes');
            $table->boolean('checkin_somente_inscritos')->default(true);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('eventos', function (Blueprint $table) {
            //
            $table->dropColumn('checkin_somente_inscritos');
            $table->dropColumn('dt_limite_inscricoes');
            $table->dropColumn('dt_inicio_inscricoes');
            $table->dropColumn('taxa_inscricao');

        });
    }
};
