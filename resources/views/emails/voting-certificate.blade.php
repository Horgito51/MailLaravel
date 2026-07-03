<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Certificado de votacion - Tu Voz PUCE</title>
</head>
<body style="margin: 0; padding: 32px; background: #ffffff; font-family: Arial, Helvetica, sans-serif;">
    <main style="max-width: 560px; margin: 0 auto;">
        <section style="border: 2px solid #1f6b95; padding: 28px 10px 34px; text-align: center; color: #1f6b95;">
            <h2 style="margin: 0 0 30px; font-size: 22px; font-weight: 700;">
                CERTIFICADO DE VOTACION
            </h2>

            <h3 style="margin: 0 0 30px; font-size: 21px; font-weight: 700;">
                {{ $email['process_title'] }}
            </h3>

            <h3 style="margin: 0 0 30px; font-size: 22px; font-weight: 700;">
                {{ $email['period'] }}
            </h3>

            <p style="display: inline-block; margin: 0 0 28px; text-align: left; font-size: 21px; line-height: 1.35; font-weight: 700;">
                Nombre: {{ $email['recipient_name'] }}<br>
                Cedula: {{ $email['id_number'] }}
            </p>

            <h3 style="margin: 0; font-size: 21px; font-weight: 700;">
                {{ $email['institution_name'] }}
            </h3>
        </section>
    </main>
</body>
</html>
