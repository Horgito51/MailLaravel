<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Credenciales de votacion - Tu Voz PUCE</title>
</head>
<body style="margin: 0; padding: 24px; background: #f5f7fa; color: #1f2933; font-family: Arial, Helvetica, sans-serif;">
    <main style="max-width: 720px; margin: 0 auto; background: #ffffff; border: 1px solid #d7dee8; padding: 32px;">
        <h2 style="margin: 0 0 8px; color: #1f6b95; text-align: center; font-size: 20px;">
            PONTIFICIA UNIVERSIDAD CATOLICA DEL ECUADOR
        </h2>

        <h3 style="margin: 0 0 28px; color: #1f6b95; text-align: center; font-size: 16px; line-height: 1.45;">
            {{ $email['process_title'] }}
        </h3>

        <p>Estimado/a {{ $email['recipient_name'] }},</p>

        <p>Para el proceso de elecciones debe tomar en cuenta las siguientes consideraciones:</p>

        <ul style="line-height: 1.55;">
            <li>El proceso es virtual, por lo que unicamente necesita contar con acceso a internet.</li>
            <li>Se recomienda utilizar las ultimas versiones de Google Chrome, Microsoft Edge, Mozilla Firefox o Safari.</li>
            <li>El proceso de votaciones estara habilitado el dia {{ $email['voting_date'] }} desde las {{ $email['start_time'] }} hasta las {{ $email['end_time'] }}.</li>
            @if (! empty($email['support_emails']))
                <li>Si presenta problemas con sus credenciales, comuniquese con el tribunal electoral a los correos: {{ implode(' / ', $email['support_emails']) }}.</li>
            @endif
        </ul>

        <h3 style="margin-top: 28px; color: #1f6b95;">SISTEMA</h3>
        <p>Acceda al sistema a traves del siguiente enlace:</p>
        <p>
            <a href="{{ $email['system_url'] }}" style="display: inline-block; color: #ffffff; background: #1f6b95; padding: 10px 18px; text-decoration: none; font-weight: bold;">
                TU VOZ
            </a>
        </p>

        <h3 style="margin-top: 28px; color: #1f6b95;">CREDENCIALES</h3>
        <p><strong>USUARIO:</strong> {{ $email['username'] }}</p>
        <p><strong>CLAVE:</strong> {{ $email['password'] }}</p>

        <p style="margin-top: 32px;">Atentamente,</p>
        <p>Tribunal Electoral<br>Con el apoyo de la Direccion de Informatica - PUCE</p>
    </main>
</body>
</html>
