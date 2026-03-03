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
        Schema::table('criancas', function (Blueprint $coluna) {
            // autoriza_imagem: Permissão para uso de fotos em redes sociais/eventos
            $coluna->boolean('autoriza_imagem')->default(false)->after('foto'); 
            
            // termo_responsabilidade: Confirmação de que os pais leram as regras
            $coluna->boolean('termo_responsabilidade')->default(false)->after('autoriza_imagem');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('criancas', function (Blueprint $coluna) {
            $coluna->dropColumn(['autoriza_imagem', 'termo_responsabilidade']);
        });
    }
};
