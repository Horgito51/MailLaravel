# Tu Voz - Backend Laravel Mailpit

Microservicio Laravel para enviar correos de prueba del sistema Tu Voz 2.0 mediante Mailpit.

Este proyecto no administra elecciones ni votantes. Su responsabilidad es recibir solicitudes HTTP desde el backend principal en CodeIgniter y enviar correos relacionados con:

- Credenciales de votacion.
- Certificados de participacion.

En desarrollo usa Mailpit como servidor SMTP local, por lo que los correos no salen a buzones reales.

## Stack

- Laravel 13.
- PHP 8.3 o superior.
- Mailpit para captura local de correos.
- PHPUnit para pruebas.
- Vite/Tailwind incluidos por el esqueleto Laravel, aunque el flujo principal es API.

## Requisitos

- PHP 8.3 o superior.
- Composer.
- Node.js y npm si se necesita compilar assets.
- Mailpit ejecutandose localmente.
- Backend CodeIgniter Tu Voz configurado para consumir este servicio.

Puertos usados normalmente en desarrollo:

```txt
Laravel Mailpit backend: http://127.0.0.1:8013
Mailpit SMTP:            127.0.0.1:1025
Mailpit UI:              http://127.0.0.1:8025
```

## Instalacion

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
php artisan migrate
npm install
```

Si no se van a tocar assets del frontend Laravel, `npm install` no es necesario para probar los endpoints de correo.

## Configuracion

El archivo `.env.example` ya viene preparado para Mailpit:

```dotenv
APP_NAME="Tu Voz Mailpit Backend"
APP_ENV=local
APP_DEBUG=true

MAIL_MAILER=smtp
MAIL_HOST=127.0.0.1
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="tuvoz-noreply@info.puce.edu.ec"
MAIL_FROM_NAME="${APP_NAME}"
```

Por defecto el proyecto usa SQLite:

```dotenv
DB_CONNECTION=sqlite
```

Si el archivo de base de datos no existe, se puede crear antes de migrar:

```powershell
New-Item -ItemType File -Force database/database.sqlite
php artisan migrate
```

## Levantar En Desarrollo

1. Levantar Mailpit.

```powershell
mailpit
```

2. Levantar Laravel en el puerto esperado por CodeIgniter.

```powershell
php artisan serve --host=127.0.0.1 --port=8013
```

3. Abrir la bandeja de Mailpit:

```txt
http://127.0.0.1:8025
```

## Integracion Con CodeIgniter

El backend principal `server-backend` consume este servicio desde la variable:

```dotenv
tuvoz.mailpit_backend_url=http://127.0.0.1:8013
```

Cuando CodeIgniter genera claves de votacion o detecta que un votante termino su proceso, llama a los endpoints de este proyecto para enviar el correo correspondiente hacia Mailpit.

## Endpoints

Base local recomendada:

```txt
http://127.0.0.1:8013
```

### Enviar Credenciales De Votacion

```http
POST /api/v1/emails/voting-credentials
Content-Type: application/json
```

Payload:

```json
{
  "recipient_email": "votante@puce.edu.ec",
  "recipient_name": "NOMBRE DEL VOTANTE",
  "process_title": "PROCESO ELECTORAL - REPRESENTANTE ESTUDIANTIL FEUCE - PERIODO 2025-02",
  "voting_date": "2025-12-10",
  "start_time": "08h00",
  "end_time": "16h00",
  "system_url": "http://localhost:5173/login/votante",
  "username": "CEDULA o PASAPORTE",
  "password": "clave-generada",
  "support_emails": [
    "soporte1@puce.edu.ec",
    "soporte2@puce.edu.ec"
  ]
}
```

Respuesta exitosa:

```json
{
  "success": true,
  "message": "Correo de credenciales enviado a Mailpit.",
  "data": {
    "endpoint": "voting-credentials",
    "recipient_email": "votante@puce.edu.ec",
    "subject": "Credenciales de votacion - Tu Voz PUCE",
    "transport": "smtp"
  }
}
```

### Enviar Certificado De Participacion

```http
POST /api/v1/emails/voting-certificate
Content-Type: application/json
```

Payload:

```json
{
  "recipient_email": "votante@puce.edu.ec",
  "recipient_name": "NOMBRE DEL VOTANTE",
  "id_number": "1750000000",
  "process_title": "Representante Estudiantil FEUCE - 2025/02",
  "period": "2025",
  "institution_name": "Pontificia Universidad Catolica del Ecuador",
  "voted_at": "2025-12-10 12:44:00"
}
```

Respuesta exitosa:

```json
{
  "success": true,
  "message": "Certificado de votacion enviado a Mailpit.",
  "data": {
    "endpoint": "voting-certificate",
    "recipient_email": "votante@puce.edu.ec",
    "subject": "Certificado de votacion - Tu Voz PUCE",
    "transport": "smtp"
  }
}
```

## Validaciones Principales

Credenciales de votacion:

- `recipient_email`: requerido, email valido.
- `recipient_name`: requerido.
- `process_title`: requerido.
- `voting_date`: requerido en formato `YYYY-MM-DD`.
- `start_time`: requerido.
- `end_time`: requerido.
- `system_url`: requerido, URL valida.
- `username`: requerido.
- `password`: requerido.
- `support_emails`: opcional, arreglo de emails validos.

Certificado de participacion:

- `recipient_email`: requerido, email valido.
- `recipient_name`: requerido.
- `id_number`: requerido.
- `process_title`: requerido.
- `period`: requerido.
- `institution_name`: requerido.
- `voted_at`: requerido en formato `YYYY-MM-DD HH:mm:ss`.

Si el payload no cumple estas reglas, Laravel responde `422 Unprocessable Entity` con los errores de validacion.

## Pruebas

Ejecutar toda la suite:

```powershell
php artisan test
```

Tambien se puede usar el script de Composer:

```powershell
composer test
```

Las pruebas de endpoints usan `Mail::fake()`, por lo que no necesitan Mailpit levantado.

## Comandos Utiles

```powershell
php artisan serve --host=127.0.0.1 --port=8013
php artisan test
php artisan route:list
npm run dev
npm run build
```

## Estructura Relevante

```txt
app/
  Http/
    Controllers/Api/V1/EmailController.php
    Requests/SendVotingCredentialsRequest.php
    Requests/SendVotingCertificateRequest.php
  Mail/
    VotingCredentialsMail.php
    VotingCertificateMail.php
resources/
  views/
    emails/
routes/
  api.php
tests/
  Feature/EmailEndpointTest.php
```

## Consideraciones

- Este servicio esta pensado para pruebas locales con Mailpit.
- No guarda votos, votantes ni procesos.
- No autentica por token actualmente; se asume consumo desde el backend CodeIgniter en ambiente controlado.
- Si Mailpit o el servidor SMTP no estan disponibles, el endpoint responde error `502`.
- Para produccion se debe cambiar la configuracion SMTP y revisar autenticacion, CORS, logs y variables sensibles.
