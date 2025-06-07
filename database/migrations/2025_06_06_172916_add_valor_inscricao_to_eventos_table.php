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
        //inlcuir valor de taxa de inscrição para eventos
        Schema::table('eventos', function (Blueprint $table) {
            $table->decimal('valor_inscricao', 8, 2)->nullable()->after('banner');
        });

        //incluir status de pagamento na tabela de check-ins
        Schema::table('check_ins', function (Blueprint $table){
            $table->integer('status_pagamento')->nullable()->after('evento_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //remover valor de taxa de inscrição para eventos
        Schema::table('eventos', function (Blueprint $table) {
            $table->dropColumn('valor_inscricao');
        });

        //remover status de pagamento na tabela de check-ins
        Schema::table('check_ins', function (Blueprint $table){
            $table->dropColumn('status_pagamento');
        });
    }
};
