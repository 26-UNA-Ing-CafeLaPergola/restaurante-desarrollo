<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Agrega los campos para registrar el último inicio de sesión (auditoría).
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->timestamp('ultimo_login_at')->nullable()->after('bloqueado_hasta');
            $table->string('ip_ultimo_login', 45)->nullable()->after('ultimo_login_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['ultimo_login_at', 'ip_ultimo_login']);
        });
    }
};
