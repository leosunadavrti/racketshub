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
        // Tabela para os patrocinadores
        Schema::create('sponsors', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('logo_url')->nullable();
            $table->string('website_url')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // Tabela pivot para associar patrocinadores a eventos
        Schema::create('event_sponsors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained()->onDelete('cascade');
            $table->foreignId('sponsor_id')->constrained()->onDelete('cascade');
            $table->timestamps();

            $table->unique(['event_id', 'sponsor_id']);
        });

        // Tabela para os vouchers de desconto
        Schema::create('vouchers', function (Blueprint $table) {
            $table->id();
            // Um voucher pode pertencer a um patrocinador específico ou ser da plataforma (nulo)
            $table->foreignId('sponsor_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('code')->unique();
            $table->enum('discount_type', ['percentage', 'fixed'])->default('percentage');
            $table->decimal('value', 8, 2); // Ex: 10.00 para 10% ou 10.00 para 10€
            $table->integer('max_uses')->nullable();
            $table->integer('uses')->default(0);
            $table->timestamp('expires_at')->nullable();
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
        Schema::dropIfExists('vouchers');
        Schema::dropIfExists('event_sponsors');
        Schema::dropIfExists('sponsors');
    }
};
