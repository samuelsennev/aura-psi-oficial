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
            $table->boolean('automatizado')->default(true)->after('profile_photo_path');
            $table->boolean('notificar_sessao')->default(true)->after('automatizado');
            $table->boolean('notificar_pagamento')->default(true)->after('notificar_sessao');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pacientes', function (Blueprint $table) {
            $table->dropColumn('automatizado');
            $table->dropColumn('notificar_sessao');
            $table->dropColumn('notificar_pagamento');
        });
    }
};
