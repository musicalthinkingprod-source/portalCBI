<?php

namespace App\Mail;

use Google\Client as GoogleClient;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mailer\Transport\AbstractTransport;
use Symfony\Component\Mime\MessageConverter;

/**
 * Envía los correos del portal por la API de Gmail, actuando en nombre de la
 * misma cuenta de Workspace que usa Drive (GOOGLE_DRIVE_IMPERSONATE, hoy
 * comunicaciones@cbi.edu.co). Requiere que en la delegación de todo el dominio
 * de la cuenta de servicio esté autorizado el permiso gmail.send.
 */
class GmailApiTransport extends AbstractTransport
{
    protected function doSend(SentMessage $message): void
    {
        $client = new GoogleClient();
        $client->setAuthConfig(base_path(env('GOOGLE_DRIVE_CREDENTIALS', 'storage/app/google/credentials.json')));
        $client->addScope('https://www.googleapis.com/auth/gmail.send');
        $client->setSubject((string) env('GOOGLE_DRIVE_IMPERSONATE'));

        $cacert = 'C:/laragon/etc/ssl/cacert.pem';   // Laragon en Windows (igual que GoogleDriveService)
        if (is_file($cacert)) {
            $client->setHttpClient(new \GuzzleHttp\Client(['verify' => $cacert]));
        }

        $raw = rtrim(strtr(base64_encode($message->toString()), '+/', '-_'), '=');
        $respuesta = $client->authorize()->request('POST', 'https://gmail.googleapis.com/gmail/v1/users/me/messages/send', [
            'json'        => ['raw' => $raw],
            'http_errors' => false,
        ]);

        if ($respuesta->getStatusCode() >= 300) {
            throw new \RuntimeException('Gmail rechazó el envío (' . $respuesta->getStatusCode() . '): ' . mb_substr((string) $respuesta->getBody(), 0, 300));
        }
    }

    public function __toString(): string
    {
        return 'gmail-api';
    }
}
