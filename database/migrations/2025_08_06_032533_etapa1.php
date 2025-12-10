<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {

        // Tabela de perfis, com dados adicionais dos usuários
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->text('bio')->nullable();
            $table->string('photo_url')->nullable();
            // JSONB para armazenar atributos flexíveis do jogador
            $table->jsonb('attributes')->nullable()->comment('Ex: peso, altura, mão, backhand');
            // JSONB para armazenar configurações de privacidade e disponibilidade
            $table->jsonb('settings')->nullable()->comment('Ex: perfil_publico, notificacoes');
            $table->timestamps();
        });

        // Tabela para as equipes
        Schema::create('teams', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('captain_id')->constrained('users')->onDelete('cascade');
            $table->string('logo_url')->nullable();
            $table->timestamps();
        });

        // Tabela pivot para relacionar usuários e equipes (membros)
        Schema::create('team_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->timestamps();

            $table->unique(['team_id', 'user_id']);
        });

        // Tabela para as duplas
        Schema::create('doubles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('player1_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('player2_id')->constrained('users')->onDelete('cascade');
            $table->timestamps();

            // Garante que a dupla seja única, independentemente da ordem dos jogadores
            $table->unique(['player1_id', 'player2_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('doubles');
        Schema::dropIfExists('team_members');
        Schema::dropIfExists('teams');
        Schema::dropIfExists('profiles');
        Schema::dropIfExists('users');
    }
};
