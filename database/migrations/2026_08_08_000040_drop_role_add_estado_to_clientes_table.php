<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('clientes', function (Blueprint $table) {
            $table->dropColumn('role');
        });

        Schema::table('clientes', function (Blueprint $table) {
            $table->string('estado')->default('activo')->after('password');
        });
    }

    public function down(): void
    {
        Schema::table('clientes', function (Blueprint $table) {
            $table->dropColumn('estado');
        });

        Schema::table('clientes', function (Blueprint $table) {
            $table->string('role')->default('cliente')->after('password');
        });
    }
};
