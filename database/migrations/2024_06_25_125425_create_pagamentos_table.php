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
        Schema::create('pagamentos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('paciente_id');
            $table->unsignedBigInteger('sessao_id');
            $table->string('valor');
            $table->string('recorrencia');
            $table->string('ocasiao');
            $table->string('chave_pix');
            $table->date('data_cobranca');
            $table->date('data_pagamento')->nullable();

            // 0 - Não notificado, 1 - Notificado, 2 - Pago, 3 - Pendente (notificado e não pago)
            $table->string('status')->default('0');
            $table->timestamps();

            $table->foreign('paciente_id')->references('id')->on('pacientes')->onDelete('cascade');
            $table->foreign('sessao_id')->references('id')->on('sessoes')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pagamentos');
    }
};
