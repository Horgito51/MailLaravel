<?php

namespace Tests\Feature;

use App\Mail\VotingCertificateMail;
use App\Mail\VotingCredentialsMail;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class EmailEndpointTest extends TestCase
{
    public function test_exposes_the_voting_credentials_endpoint(): void
    {
        Mail::fake();

        $this->postJson('/api/v1/emails/voting-credentials', $this->validCredentialsPayload())
            ->assertOk()
            ->assertJson([
                'success' => true,
                'message' => 'Correo de credenciales enviado a Mailpit.',
                'data' => [
                    'endpoint' => 'voting-credentials',
                    'recipient_email' => 'jorge.jara@puce.edu.ec',
                    'subject' => 'Credenciales de votacion - Tu Voz PUCE',
                ],
            ]);

        Mail::assertSent(VotingCredentialsMail::class, function (VotingCredentialsMail $mail): bool {
            return $mail->hasTo('jorge.jara@puce.edu.ec')
                && $mail->payload['password'] === 'mxrzfvgl'
                && $mail->payload['process_title'] === 'PROCESO ELECTORAL - REPRESENTANTE ESTUDIANTIL FEUCE - PERIODO 2025-02';
        });
    }

    public function test_exposes_the_voting_certificate_endpoint(): void
    {
        Mail::fake();

        $this->postJson('/api/v1/emails/voting-certificate', $this->validCertificatePayload())
            ->assertOk()
            ->assertJson([
                'success' => true,
                'message' => 'Certificado de votacion enviado a Mailpit.',
                'data' => [
                    'endpoint' => 'voting-certificate',
                    'recipient_email' => 'jorge.jara@puce.edu.ec',
                    'subject' => 'Certificado de votacion - Tu Voz PUCE',
                ],
            ]);

        Mail::assertSent(VotingCertificateMail::class, function (VotingCertificateMail $mail): bool {
            return $mail->hasTo('jorge.jara@puce.edu.ec')
                && $mail->payload['id_number'] === '1750262568'
                && $mail->payload['process_title'] === 'Representante Estudiantil FEUCE - 2025/02';
        });
    }

    public function test_rejects_invalid_voting_credentials_payload(): void
    {
        Mail::fake();

        $this->postJson('/api/v1/emails/voting-credentials', [
            'recipient_email' => 'correo-invalido',
            'password' => '',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors([
                'recipient_email',
                'recipient_name',
                'process_title',
                'voting_date',
                'start_time',
                'end_time',
                'system_url',
                'username',
                'password',
            ]);

        Mail::assertNothingSent();
    }

    public function test_rejects_invalid_voting_certificate_payload(): void
    {
        Mail::fake();

        $this->postJson('/api/v1/emails/voting-certificate', [
            'recipient_email' => 'correo-invalido',
            'voted_at' => '10/12/2025 12:44',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors([
                'recipient_email',
                'recipient_name',
                'id_number',
                'process_title',
                'period',
                'institution_name',
                'voted_at',
            ]);

        Mail::assertNothingSent();
    }

    private function validCredentialsPayload(): array
    {
        return [
            'recipient_email' => 'jorge.jara@puce.edu.ec',
            'recipient_name' => 'JARA PERRAZO JORGE ANDRE',
            'process_title' => 'PROCESO ELECTORAL - REPRESENTANTE ESTUDIANTIL FEUCE - PERIODO 2025-02',
            'voting_date' => '2025-12-10',
            'start_time' => '08h00',
            'end_time' => '16h00',
            'system_url' => 'https://tuvoz.puce.edu.ec',
            'username' => 'CEDULA o PASAPORTE',
            'password' => 'mxrzfvgl',
            'support_emails' => [
                'FJLLERENA@puce.edu.ec',
                'SNRAJA@puce.edu.ec',
            ],
        ];
    }

    private function validCertificatePayload(): array
    {
        return [
            'recipient_email' => 'jorge.jara@puce.edu.ec',
            'recipient_name' => 'JORGE ANDRE JARA PERRAZO',
            'id_number' => '1750262568',
            'process_title' => 'Representante Estudiantil FEUCE - 2025/02',
            'period' => '2025',
            'institution_name' => 'Pontificia Universidad Catolica del Ecuador',
            'voted_at' => '2025-12-10 12:44:00',
        ];
    }
}
