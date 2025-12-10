<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('sports', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->timestamps();
        });

        // Adiciona a coluna sport_id à tabela de convites
        Schema::table('game_invites', function (Blueprint $table) {
            $table->foreignId('sport_id')->nullable()->after('recipient_id')->constrained()->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('game_invites', function (Blueprint $table) {
            $table->dropForeign(['sport_id']);
            $table->dropColumn('sport_id');
        });
        Schema::dropIfExists('sports');
    }
};
