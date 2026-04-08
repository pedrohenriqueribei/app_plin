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
        //
        Schema::table('coordenadores', function (Blueprint $table) {
            $table->string('created_by_type')->nullable()->after('created_by');
            $table->string('updated_by_type')->nullable()->after('updated_by');
        });

        Schema::table('cultos', function (Blueprint $table) {
            $table->string('created_by_type')->nullable()->after('created_by');
            $table->string('updated_by_type')->nullable()->after('updated_by');
        });

        Schema::table('eventos', function (Blueprint $table) {
            $table->string('created_by_type')->nullable()->after('created_by');
            $table->string('updated_by_type')->nullable()->after('updated_by');
        });

        Schema::table('escalas', function (Blueprint $table) {
            $table->string('created_by_type')->nullable()->after('created_by');
            $table->string('updated_by_type')->nullable()->after('updated_by');
        });

        Schema::table('escala_eventos', function (Blueprint $table) {
            $table->string('created_by_type')->nullable()->after('created_by');
            $table->string('updated_by_type')->nullable()->after('updated_by');
        });

        Schema::table('reunioes', function (Blueprint $table) {
            $table->string('created_by_type')->nullable()->after('created_by');
            $table->string('updated_by_type')->nullable()->after('updated_by');
        });

        Schema::table('equipes_eventos', function (Blueprint $table) {
            $table->string('created_by_type')->nullable()->after('created_by');
            $table->string('updated_by_type')->nullable()->after('updated_by');
        });


        Schema::table('integrantes_equipes', function (Blueprint $table) {
            $table->string('created_by_type')->nullable()->after('created_by');
            $table->string('updated_by_type')->nullable()->after('updated_by');
        });

        Schema::table('pastores', function (Blueprint $table) {
            $table->string('created_by_type')->nullable()->after('created_by');
            $table->string('updated_by_type')->nullable()->after('updated_by');
        });

        Schema::table('igrejas', function (Blueprint $table) {
            $table->string('created_by_type')->nullable()->after('created_by');
            $table->string('updated_by_type')->nullable()->after('updated_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //

        Schema::table('coordenadores', function (Blueprint $table) {
            $table->dropColumn('created_by_type');
            $table->dropColumn('updated_by_type');
        });

        Schema::table('cultos', function (Blueprint $table) {
            $table->dropColumn('created_by_type');
            $table->dropColumn('updated_by_type');
        });

        Schema::table('eventos', function (Blueprint $table) {
            $table->dropColumn('created_by_type');
            $table->dropColumn('updated_by_type');
        });

        Schema::table('escalas', function (Blueprint $table) {
            $table->dropColumn('created_by_type');
            $table->dropColumn('updated_by_type');
        });

        Schema::table('escala_eventos', function (Blueprint $table) {
            $table->dropColumn('created_by_type');
            $table->dropColumn('updated_by_type');
        });

        Schema::table('reunioes', function (Blueprint $table) {
            $table->dropColumn('created_by_type');
            $table->dropColumn('updated_by_type');
        });

        Schema::table('equipes_eventos', function (Blueprint $table) {
            $table->dropColumn('created_by_type');
            $table->dropColumn('updated_by_type');
        });


        Schema::table('integrantes_equipes', function (Blueprint $table) {
            $table->dropColumn('created_by_type');
            $table->dropColumn('updated_by_type');
        });

        Schema::table('pastores', function (Blueprint $table) {
            $table->dropColumn('created_by_type');
            $table->dropColumn('updated_by_type');
        });

        Schema::table('igrejas', function (Blueprint $table) {
            $table->dropColumn('created_by_type');
            $table->dropColumn('updated_by_type');
        });

    }
};
