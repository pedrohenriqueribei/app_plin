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
        //tornar a classe mãe autenticável
        Schema::table('maes' , function(Blueprint $table){
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
        });

        //tornar a classe pai autenticável
        Schema::table('pais' , function(Blueprint $table){
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //remover os campos de autenticação
        Schema::table('maes' , function(Blueprint $table) {
            $table->dropColumn('email_verified_at');
            $table->dropColumn('password');
            $table->dropRememberToken();
        });

        //remover os campos de autenticação
        Schema::table('pais' , function(Blueprint $table) {
            //Isso evita erro no rollback ou no refresh do banco.
            if (Schema::hasColumn('maes', 'email_verified_at')) {
                $table->dropColumn('email_verified_at');
            }

            if (Schema::hasColumn('maes', 'password')) {
                $table->dropColumn('password');
            }

            if (Schema::hasColumn('maes', 'remember_token')) {
                $table->dropRememberToken();
            }
        });
    }
};
