<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\SendVotingCertificateRequest;
use App\Http\Requests\SendVotingCredentialsRequest;
use App\Mail\VotingCertificateMail;
use App\Mail\VotingCredentialsMail;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Mail;
use Throwable;

class EmailController extends Controller
{
    public function sendVotingCredentials(SendVotingCredentialsRequest $request): JsonResponse
    {
        $data = $request->validated();

        try {
            Mail::to($data['recipient_email'], $data['recipient_name'])
                ->send(new VotingCredentialsMail($data));
        } catch (Throwable $exception) {
            report($exception);

            return response()->json([
                'success' => false,
                'message' => 'No se pudo enviar el correo de credenciales.',
                'data' => [
                    'endpoint' => 'voting-credentials',
                    'recipient_email' => $data['recipient_email'],
                    'transport' => config('mail.default'),
                ],
            ], 502);
        }

        return response()->json([
            'success' => true,
            'message' => 'Correo de credenciales enviado a Mailpit.',
            'data' => [
                'endpoint' => 'voting-credentials',
                'recipient_email' => $data['recipient_email'],
                'subject' => 'Credenciales de votacion - Tu Voz PUCE',
                'transport' => config('mail.default'),
            ],
        ]);
    }

    public function sendVotingCertificate(SendVotingCertificateRequest $request): JsonResponse
    {
        $data = $request->validated();

        try {
            Mail::to($data['recipient_email'], $data['recipient_name'])
                ->send(new VotingCertificateMail($data));
        } catch (Throwable $exception) {
            report($exception);

            return response()->json([
                'success' => false,
                'message' => 'No se pudo enviar el certificado de votacion.',
                'data' => [
                    'endpoint' => 'voting-certificate',
                    'recipient_email' => $data['recipient_email'],
                    'transport' => config('mail.default'),
                ],
            ], 502);
        }

        return response()->json([
            'success' => true,
            'message' => 'Certificado de votacion enviado a Mailpit.',
            'data' => [
                'endpoint' => 'voting-certificate',
                'recipient_email' => $data['recipient_email'],
                'subject' => 'Certificado de votacion - Tu Voz PUCE',
                'transport' => config('mail.default'),
            ],
        ]);
    }
}
