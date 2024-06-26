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
        Schema::table('sessoes', function (Blueprint $table) {
            $table->string('recorrencia')->after('titulo');
            $table->string('dia_da_semana')->after('recorrencia');
            $table->string('horario_inicio')->after('dia_da_semana');
            $table->string('horario_termino')->after('horario_inicio');
            $table->string('data_formatada')->after('horario_termino')->nullable();

            // 0 = Não notificada, 1 = Notificada, 2 = Confirmada, 3 = Reagendamento, 4 = Cancelada
            $table->string('status')->default('0')->after('data_formatada');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sessoes', function (Blueprint $table) {
            $table->dropColumn('recorrencia');
            $table->dropColumn('dia_da_semana');
            $table->dropColumn('horario_inicio');
            $table->dropColumn('horario_termino');
            $table->dropColumn('data_formatada');
            $table->dropColumn('status');
        });
    }
};
