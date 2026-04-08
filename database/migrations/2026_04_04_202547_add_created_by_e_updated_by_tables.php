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
            $table->unsignedBigInteger('created_by')->nullable()->after('created_at');
            $table->string('created_by_type')->nullable();

            $table->unsignedBigInteger('updated_by')->nullable()->after('updated_at');
            $table->string('updated_by_type')->nullable();
        });

        Schema::table('cultos', function (Blueprint $table) {
            $table->unsignedBigInteger('created_by')->nullable()->after('created_at');
            $table->string('created_by_type')->nullable();

            $table->unsignedBigInteger('updated_by')->nullable()->after('updated_at');
            $table->string('updated_by_type')->nullable();
        });

        Schema::table('eventos', function (Blueprint $table) {
            $table->unsignedBigInteger('created_by')->nullable()->after('created_at');
            $table->string('created_by_type')->nullable();

            $table->unsignedBigInteger('updated_by')->nullable()->after('updated_at');
            $table->string('updated_by_type')->nullable();
        });

        Schema::table('escalas', function (Blueprint $table) {
            $table->unsignedBigInteger('created_by')->nullable()->after('created_at');
            $table->string('created_by_type')->nullable();

            $table->unsignedBigInteger('updated_by')->nullable()->after('updated_at');
            $table->string('updated_by_type')->nullable();
        });

        Schema::table('escala_eventos', function (Blueprint $table) {
            $table->unsignedBigInteger('created_by')->nullable()->after('created_at');
            $table->string('created_by_type')->nullable();

            $table->unsignedBigInteger('updated_by')->nullable()->after('updated_at');
            $table->string('updated_by_type')->nullable();
        });

        Schema::table('reunioes', function (Blueprint $table) {
            $table->unsignedBigInteger('created_by')->nullable()->after('created_at');
            $table->string('created_by_type')->nullable();

            $table->unsignedBigInteger('updated_by')->nullable()->after('updated_at');
            $table->string('updated_by_type')->nullable();
        });

        Schema::table('equipes_eventos', function (Blueprint $table) {
            $table->unsignedBigInteger('created_by')->nullable()->after('created_at');
            $table->string('created_by_type')->nullable();

            $table->unsignedBigInteger('updated_by')->nullable()->after('updated_at');
            $table->string('updated_by_type')->nullable();
        });


        Schema::table('integrantes_equipes', function (Blueprint $table) {
            $table->unsignedBigInteger('created_by')->nullable()->after('created_at');
            $table->string('created_by_type')->nullable();

            $table->unsignedBigInteger('updated_by')->nullable()->after('updated_at');
            $table->string('updated_by_type')->nullable();
        });

        Schema::table('pastores', function (Blueprint $table) {
            $table->unsignedBigInteger('created_by')->nullable()->after('created_at');
            $table->string('created_by_type')->nullable();

            $table->unsignedBigInteger('updated_by')->nullable()->after('updated_at');
            $table->string('updated_by_type')->nullable();
        });

        Schema::table('igrejas', function (Blueprint $table) {
            $table->unsignedBigInteger('created_by')->nullable()->after('created_at');
            $table->string('created_by_type')->nullable();

            $table->unsignedBigInteger('updated_by')->nullable()->after('updated_at');
            $table->string('updated_by_type')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
        Schema::table('coordenadores', function (Blueprint $table) {
            $table->dropColumn('created_by');
            $table->dropColumn('updated_by');

            $table->dropColumn('created_by_type');
            $table->dropColumn('updated_by_type');
        });

        Schema::table('cultos', function (Blueprint $table) {
            $table->dropColumn('created_by');
            $table->dropColumn('updated_by');

            $table->dropColumn('created_by_type');
            $table->dropColumn('updated_by_type');
        });

        Schema::table('eventos', function (Blueprint $table) {
            $table->dropColumn('created_by');
            $table->dropColumn('updated_by');

            $table->dropColumn('created_by_type');
            $table->dropColumn('updated_by_type');
        });

        Schema::table('escalas', function (Blueprint $table) {
            $table->dropColumn('created_by');
            $table->dropColumn('updated_by');

            $table->dropColumn('created_by_type');
            $table->dropColumn('updated_by_type');
        });

        Schema::table('escala_eventos', function (Blueprint $table) {
            $table->dropColumn('created_by');
            $table->dropColumn('updated_by');

            $table->dropColumn('created_by_type');
            $table->dropColumn('updated_by_type');
        });

        Schema::table('reunioes', function (Blueprint $table) {
            $table->dropColumn('created_by');
            $table->dropColumn('updated_by');

            $table->dropColumn('created_by_type');
            $table->dropColumn('updated_by_type');
        });

        Schema::table('equipes_eventos', function (Blueprint $table) {
            $table->dropColumn('created_by');
            $table->dropColumn('updated_by');

            $table->dropColumn('created_by_type');
            $table->dropColumn('updated_by_type');
        });


        Schema::table('integrantes_equipes', function (Blueprint $table) {
            $table->dropColumn('created_by');
            $table->dropColumn('updated_by');

            $table->dropColumn('created_by_type');
            $table->dropColumn('updated_by_type');
        });

        Schema::table('pastores', function (Blueprint $table) {
            $table->dropColumn('created_by');
            $table->dropColumn('updated_by');

            $table->dropColumn('created_by_type');
            $table->dropColumn('updated_by_type');
        });

        Schema::table('igrejas', function (Blueprint $table) {
            $table->dropColumn('created_by');
            $table->dropColumn('updated_by');

            $table->dropColumn('created_by_type');
            $table->dropColumn('updated_by_type');
        });
    }
};
