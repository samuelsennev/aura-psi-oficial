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
        Schema::create('historico_pacientes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            // (ação) 1: adicionado; 2: excluído; 3: encaminhado; 4: alta; 6: outro.
            $table->integer('acao');
            $table->string('motivo')->nullable();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('historico_pacientes');
    }
};
