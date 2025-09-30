<?php

namespace SlimSeed\Infrastructure\Services\Auth;

use SlimSeed\Domain\Services\EmailServiceInterface;
use Psr\Log\LoggerInterface;

/**
 * Servicio de email para verificación y recuperación de contraseña
 * Implementa el puerto EmailServiceInterface
 */
class EmailService implements EmailServiceInterface
{
    private LoggerInterface $logger;
    private string $fromAddress;
    private string $fromName;
    private string $appUrl;

    public function __construct(LoggerInterface $logger)
    {
        $this->logger = $logger;
        $this->fromAddress = $_ENV['MAIL_FROM_ADDRESS'] ?? 'noreply@emit.com';
        $this->fromName = $_ENV['MAIL_FROM_NAME'] ?? 'EMIT Auth';
        $this->appUrl = $_ENV['APP_URL'] ?? 'http://localhost';
    }

    public function sendVerificationEmail(string $email, string $token): void
    {
        $subject = 'Verifica tu cuenta - EMIT Auth';
        $verificationUrl = $this->appUrl . "/verify-email?token={$token}";
        
        $message = $this->buildVerificationEmailMessage($verificationUrl);
        
        $this->sendEmail($email, $subject, $message);
    }

    public function sendPasswordResetEmail(string $email, string $token): void
    {
        $subject = 'Restablece tu contraseña - EMIT Auth';
        $resetUrl = $this->appUrl . "/reset-password?token={$token}";
        
        $message = $this->buildPasswordResetEmailMessage($resetUrl);
        
        $this->sendEmail($email, $subject, $message);
    }

    private function buildVerificationEmailMessage(string $verificationUrl): string
    {
        return "
        <html>
        <body>
            <h2>Verifica tu cuenta</h2>
            <p>Hola,</p>
            <p>Gracias por registrarte en EMIT Auth. Para completar tu registro, por favor verifica tu dirección de email haciendo clic en el siguiente enlace:</p>
            <p><a href=\"{$verificationUrl}\" style=\"background-color: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;\">Verificar Email</a></p>
            <p>Si el botón no funciona, copia y pega esta URL en tu navegador:</p>
            <p>{$verificationUrl}</p>
            <p>Este enlace expirará en 24 horas.</p>
            <p>Si no creaste una cuenta, puedes ignorar este email.</p>
            <br>
            <p>Saludos,<br>El equipo de EMIT</p>
        </body>
        </html>
        ";
    }

    private function buildPasswordResetEmailMessage(string $resetUrl): string
    {
        return "
        <html>
        <body>
            <h2>Restablece tu contraseña</h2>
            <p>Hola,</p>
            <p>Recibimos una solicitud para restablecer la contraseña de tu cuenta. Si fuiste tú, haz clic en el siguiente enlace:</p>
            <p><a href=\"{$resetUrl}\" style=\"background-color: #dc3545; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;\">Restablecer Contraseña</a></p>
            <p>Si el botón no funciona, copia y pega esta URL en tu navegador:</p>
            <p>{$resetUrl}</p>
            <p>Este enlace expirará en 1 hora.</p>
            <p>Si no solicitaste este cambio, puedes ignorar este email.</p>
            <br>
            <p>Saludos,<br>El equipo de EMIT</p>
        </body>
        </html>
        ";
    }

    private function sendEmail(string $to, string $subject, string $message): void
    {
        // En un entorno de producción, aquí integrarías con un servicio de email real
        // como SendGrid, Mailgun, AWS SES, etc.
        
        $headers = [
            'MIME-Version: 1.0',
            'Content-type: text/html; charset=UTF-8',
            'From: ' . $this->fromName . ' <' . $this->fromAddress . '>',
            'Reply-To: ' . $this->fromAddress,
            'X-Mailer: PHP/' . phpversion()
        ];

        // Para desarrollo, solo logueamos el email
        if ($_ENV['APP_ENV'] === 'local') {
            $this->logger->info("Email would be sent to: {$to}", [
                'subject' => $subject,
                'message' => $message
            ]);
            return;
        }

        // En producción, enviar el email real
        mail($to, $subject, $message, implode("\r\n", $headers));
    }
}
