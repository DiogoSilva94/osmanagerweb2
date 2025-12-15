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
        Schema::create('ordem_servicos', function (Blueprint $table) {
            $table->id();
            $table->string('codigo_os')->unique();
            $table->string('nome');
            $table->string('tecnico_nome')->nullable();
            $table->text('descricao')->nullable();
            $table->string('status')->nullable();
            $table->date('data_abertura')->nullable();
            $table->date('data_conclusao')->nullable();
            $table->text('solucao')->nullable();
            $table->text('observacoes')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ordem_servicos');
    }
};
