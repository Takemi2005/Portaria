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
    Schema::create('autorizacoes_saida', function (Blueprint $table) {
        $table->id();
        $table->foreignId('aluno_id')->constrained('alunos');
        $table->foreignId('solicitado_por')->constrained('users');
        $table->boolean('aprovado_professor')->default(false);
        $table->boolean('validado_portaria')->default(false);
        $table->text('motivo');
        $table->string('status')->default('pendente');
        $table->timestamp('data_solicitacao')->nullable();
        $table->timestamp('data_saida')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('autorizacoes_saida');
    }
};
