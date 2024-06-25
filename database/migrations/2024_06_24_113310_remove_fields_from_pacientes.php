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
        Schema::table('pacientes', function (Blueprint $table) {
            $table->dropColumn('valor_sessao');
            $table->dropColumn('recorrencia_consulta');
            $table->dropColumn('dia_da_semana');
            $table->dropColumn('horario_inicio');
            $table->dropColumn('horario_termino');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pacientes', function (Blueprint $table) {
            $table->string('valor_sessao')->after('nome');
            $table->string('recorrencia_consulta')->after('valor_sessao');
            $table->string('dia_da_semana')->after('recorrencia_consulta');
            $table->string('horario_inicio')->after('dia_da_semana');
            $table->string('horario_termino')->after('horario_inicio');
        });
    }
};
