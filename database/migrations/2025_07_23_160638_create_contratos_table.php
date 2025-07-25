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
        Schema::create('contratos', function (Blueprint $table) {
            $table->id();
            $table->string('nome_contrato', 100)->nullable();
            $table->text('descricao');
            $table->string('tipo_contrato');
            $table->date('data_contrato');
            $table->date('inicio_contrato');
            $table->date('termino_contrato')->nullable();
            $table->string('status_contrato'); //ativo, expirado, finalizado, cancelado
            $table->date('dt_pagamento')->nullable();
            $table->decimal('vl_contrato', 8,2)->nullable()->default(0);
            $table->string('condicao_pagamento')->nullable(); //a vista, parcelado
            $table->integer('quantidade_parcelas')->default(1);
            $table->decimal('vl_parcela', 8,2)->default(0);
            $table->string('status_pagamento'); //pago, não pago, ...
            $table->string('nome_responsavel')->nullable();
            $table->string('telefone')->nullable();
            $table->text('informacoes_adicionais')->nullable();
            $table->text('clausulas')->nullable();
            $table->text('observacoes')->nullable();
            $table->foreignId('igreja_id')->constrained('igrejas')->onDelete('cascade');
            $table->foreignId('coordenador_id')->constrained('coordenadores')->onDelete('cascade');
            $table->timestamps();
        });

        Schema::create('parcelas_contrato', function(Blueprint $table) {
            $table->id();
            $table->foreignId('contrato_id')->constrained('contratos')->onDelete('cascade');
            $table->decimal('vl_parcela', 8,2)->default(0);
            $table->date('dt_vencimento')->nullable();
            $table->date('dt_pagemento')->nullable();
            $table->string('forma_pagamento')->nullable();
            $table->string('status');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parcelas_contrato');
        Schema::dropIfExists('contratos');
    }
};
