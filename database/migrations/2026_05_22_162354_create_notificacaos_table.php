<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notificacoes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('aluno_id')->constrained('alunos')->onDelete('cascade');
            $table->foreignId('destinatario_id')->constrained('users');
            $table->enum('tipo', ['email', 'whatsapp', 'sms']);
            $table->enum('canal', ['email', 'whatsapp_simulado', 'sms_simulado']);
            $table->string('assunto');
            $table->text('conteudo');
            $table->enum('status', ['pendente', 'enviado', 'falha'])->default('pendente');
            $table->text('erro')->nullable();
            $table->timestamp('enviado_em')->nullable();
            $table->timestamps();

            $table->index(['aluno_id', 'created_at']);
            $table->index(['destinatario_id', 'status']);
            $table->index(['canal', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notificacoes');
    }
};