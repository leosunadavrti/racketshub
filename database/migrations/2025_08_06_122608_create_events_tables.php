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
        // Tabela principal de eventos
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('creator_id')->constrained('users')->onDelete('cascade');
            $table->string('name');
            $table->text('description')->nullable();
            // **A CORREÇÃO:** Atualiza os valores permitidos para o tipo de evento
            $table->enum('type', ['singles', 'doubles', 'mixed', 'teams']);
            $table->string('sport')->nullable(); // Adiciona a coluna para o desporto
            $table->jsonb('ranking_config')->nullable()->comment('Regras de pontuação do evento');
            $table->foreignId('cloned_from_event_id')->nullable()->constrained('events')->onDelete('set null');
            $table->timestamp('start_date')->nullable();
            $table->timestamp('end_date')->nullable();
            $table->timestamps();
        });

        // Categorias dentro de um evento (ex: Masculino A, Feminino B)
        Schema::create('event_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->enum('format', ['simples', 'grupos_e_playoff'])->default('simples');
            $table->integer('max_participants')->nullable();
            $table->timestamps();
        });

        // Grupos dentro de uma categoria (para a fase de grupos)
        Schema::create('event_groups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_category_id')->constrained()->onDelete('cascade');
            $table->string('name'); // Ex: "Grupo A", "Grupo B"
            $table->timestamps();
        });

        // Inscrições no evento (polimórfica para aceitar Users, Doubles ou Teams)
        Schema::create('event_registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_category_id')->constrained()->onDelete('cascade');
            $table->foreignId('event_group_id')->nullable()->constrained()->onDelete('set null');
            $table->morphs('registrable'); // Cria registrable_id e registrable_type
            $table->string('status')->default('pending'); // ex: pending, confirmed, paid
            $table->timestamps();
        });

        // Tabela para os jogos/partidas
        Schema::create('matches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_category_id')->constrained()->onDelete('cascade');
            $table->foreignId('event_group_id')->nullable()->constrained()->onDelete('set null');
            // Usamos nullableMorphs para os jogadores, pois podem ser User, Double ou Team
            $table->nullableMorphs('player1');
            $table->nullableMorphs('player2');
            $table->nullableMorphs('winner');
            $table->enum('stage', ['grupo', 'playoff_oitavas', 'playoff_quartas', 'playoff_semis', 'playoff_final']);
            $table->jsonb('score')->nullable();
            $table->string('status')->default('scheduled'); // ex: scheduled, in_progress, completed, disputed
            $table->timestamp('scheduled_time')->nullable();
            $table->timestamps();
        });

        // Ranking por categoria
        Schema::create('category_rankings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_category_id')->constrained()->onDelete('cascade');
            // Polimórfico para rankear User, Double ou Team
            $table->morphs('rankable');
            $table->integer('points')->default(0);
            $table->integer('rank')->nullable();
            $table->integer('games_played')->default(0);
            $table->integer('wins')->default(0);
            $table->integer('losses')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('category_rankings');
        Schema::dropIfExists('matches');
        Schema::dropIfExists('event_registrations');
        Schema::dropIfExists('event_groups');
        Schema::dropIfExists('event_categories');
        Schema::dropIfExists('events');
    }
};
