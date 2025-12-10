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
        Schema::table('sponsors', function (Blueprint $table) {
            // Adiciona a ligação ao utilizador que criou o patrocinador
            $table->foreignId('creator_id')->nullable()->after('id')->constrained('users')->onDelete('cascade');
            // Adiciona o campo de telefone
            $table->string('phone')->nullable()->after('name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sponsors', function (Blueprint $table) {
            $table->dropForeign(['creator_id']);
            $table->dropColumn('creator_id');
            $table->dropColumn('phone');
        });
    }
};
