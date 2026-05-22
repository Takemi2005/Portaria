<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registros_portaria', function (Blueprint $table) {
            $table->id();
            $table->foreignId('aluno_id')->constrained('alunos')->onDelete('cascade');
            $table->foreignId('autorizacao_id')->nullable()->constrained('autorizacoes_saida')->onDelete('set null');
            $table->enum('tipo', ['entrada', 'saida']);
            $table->foreignId('validado_por')->constrained('users');
            $table->text('observacao')->nullable();
            $table->timestamp('data_hora');
            $table->timestamps();

            $table->index(['aluno_id', 'data_hora']);
            $table->index(['tipo', 'data_hora']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registros_portaria');
    }
};
