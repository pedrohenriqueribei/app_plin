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
        Schema::table('check_ins', function (Blueprint $table) {
            //adicionar coluna para presença ou falta
            $table->boolean('presenca')->nullable()->after('observacao_professor');
            $table->foreignId('professor_id')->nullable()->constrained('professores')->onDelete('cascade')->after('presenca');
            $table->dateTime('dt_presenca')->nullable()->after('professor_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('check_ins', function (Blueprint $table) {
            // Remover foreign key antes de remover a coluna
            $table->dropForeign(['professor_id']);
            $table->dropColumn('professor_id');

            $table->dropColumn('presenca');
            $table->dropColumn('dt_presenca');
        });
    }
};
