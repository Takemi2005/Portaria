<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Alerta de Segurança - Portaria Escolar</title>
</head>
<body style="font-family: Arial, sans-serif; background: #f3f4f6; padding: 20px; margin: 0;">
    <div style="max-width: 600px; margin: 0 auto; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
        
        <div style="padding: 24px; text-align: center; background: {{ $tipo === 'saida' ? '#dc2626' : '#16a34a' }};">
            <h1 style="color: white; margin: 0; font-size: 24px;">{{ $emoji }} ALERTA DE SEGURANÇA</h1>
            <p style="color: rgba(255,255,255,0.9); margin: 8px 0 0;">Portaria Escolar</p>
        </div>

        <div style="padding: 24px;">
            <div style="padding: 16px; border-radius: 6px; margin-bottom: 20px; background: {{ $tipo === 'saida' ? '#fef2f2' : '#f0fdf4' }}; border-left: 4px solid {{ $tipo === 'saida' ? '#dc2626' : '#16a34a' }};">
                <p style="margin: 0; font-size: 16px;">Olá, <strong>{{ $responsavel->name }}</strong>!</p>
                <p style="margin: 8px 0 0; font-size: 18px;">
                    O aluno <strong>{{ $aluno->nome }}</strong> <span style="font-weight: bold; color: {{ $tipo === 'saida' ? '#dc2626' : '#16a34a' }};">{{ $acao }}</span> em <strong>{{ $dataHora }}</strong>.
                </p>
            </div>

            <h3 style="color: #111827; margin-bottom: 12px;">📋 Detalhes</h3>
            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td style="padding: 8px; background: #f9fafb; border-bottom: 1px solid #e5e7eb;"><strong>Nome</strong></td>
                    <td style="padding: 8px; border-bottom: 1px solid #e5e7eb;">{{ $aluno->nome }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px; background: #f9fafb; border-bottom: 1px solid #e5e7eb;"><strong>Matrícula</strong></td>
                    <td style="padding: 8px; border-bottom: 1px solid #e5e7eb;">{{ $aluno->matricula }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px; background: #f9fafb; border-bottom: 1px solid #e5e7eb;"><strong>Turma</strong></td>
                    <td style="padding: 8px; border-bottom: 1px solid #e5e7eb;">{{ $aluno->turma }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px; background: #f9fafb; border-bottom: 1px solid #e5e7eb;"><strong>Horário</strong></td>
                    <td style="padding: 8px; border-bottom: 1px solid #e5e7eb;">{{ $dataHora }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px; background: #f9fafb;"><strong>Validado por</strong></td>
                    <td style="padding: 8px;">{{ $registro->validador->name ?? 'Portaria' }}</td>
                </tr>
            </table>

            @if($registro->observacao)
            <div style="background: #f3f4f6; padding: 12px; border-radius: 6px; margin-top: 16px;">
                <strong style="color: #374151; font-size: 12px;">OBSERVAÇÃO</strong>
                <p style="margin: 4px 0 0;">{{ $registro->observacao }}</p>
            </div>
            @endif

            <div style="background: #eff6ff; padding: 16px; border-radius: 6px; border-left: 4px solid #3b82f6; margin-top: 16px;">
                <p style="margin: 0; font-size: 14px; color: #1e40af;">
                    ℹ️ Este é um e-mail automático de segurança. Em caso de dúvidas, entre em contato com a escola.
                </p>
            </div>
        </div>

        <div style="padding: 16px 24px; background: #f9fafb; text-align: center; font-size: 12px; color: #6b7280;">
            <p>Portaria Escolar - Sistema de Segurança</p>
            <p>Este e-mail foi gerado automaticamente. Por favor, não responda.</p>
        </div>
    </div>
</body>
</html>