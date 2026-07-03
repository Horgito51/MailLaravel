PONTIFICIA UNIVERSIDAD CATOLICA DEL ECUADOR
{{ $email['process_title'] }}

Estimado/a {{ $email['recipient_name'] }},

Para el proceso de elecciones debe tomar en cuenta las siguientes consideraciones:

- El proceso es virtual, por lo que unicamente necesita contar con acceso a internet.
- Se recomienda utilizar las ultimas versiones de Google Chrome, Microsoft Edge, Mozilla Firefox o Safari.
- El proceso de votaciones estara habilitado el dia {{ $email['voting_date'] }} desde las {{ $email['start_time'] }} hasta las {{ $email['end_time'] }}.
@if (! empty($email['support_emails']))
- Si presenta problemas con sus credenciales, comuniquese con el tribunal electoral a los correos: {{ implode(' / ', $email['support_emails']) }}.
@endif

SISTEMA
Acceda al sistema a traves del siguiente enlace:
{{ $email['system_url'] }}

CREDENCIALES
USUARIO: {{ $email['username'] }}
CLAVE: {{ $email['password'] }}

Atentamente,
Tribunal Electoral
Con el apoyo de la Direccion de Informatica - PUCE
