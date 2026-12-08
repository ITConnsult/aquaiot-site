<?php
/**
 * Envio do contato: PHPMailer + SMTP se configurado (mesmas chaves .env que aquaiot-v2), senão mail().
 */
declare(strict_types=1);

/**
 * @return bool true se aceite pelo servidor de mail
 */
/** @param list<string> $cc cópias (opcional) */
function aquaiot_contact_send_mail(string $to, string $subject, string $plainBody, string $replyToEmail, array $cc = []): bool
{
    $cc = array_values(array_filter($cc, static fn ($e) => is_string($e) && filter_var($e, FILTER_VALIDATE_EMAIL) && strcasecmp($e, $to) !== 0));
    $from = defined('SITE_MAIL_FROM') ? SITE_MAIL_FROM : 'site@aquaiot.com.br';
    $fromName = defined('SITE_MAIL_FROM_NAME') ? SITE_MAIL_FROM_NAME : (defined('SITE_NAME') ? SITE_NAME : 'AquaIOT');

    $smtpHost = defined('SITE_SMTP_HOST') ? SITE_SMTP_HOST : '';
    $smtpPass = defined('SITE_SMTP_PASS') ? SITE_SMTP_PASS : '';
    $vendor = defined('AQUAIOT_V2_VENDOR_AUTOLOAD') ? AQUAIOT_V2_VENDOR_AUTOLOAD : '';

    if ($smtpHost !== '' && $smtpPass !== '' && $vendor !== '' && is_readable($vendor)) {
        require_once $vendor;
        try {
            $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
            $mail->isSMTP();
            $mail->Host = $smtpHost;
            $mail->SMTPAuth = true;
            $mail->Username = defined('SITE_SMTP_USER') ? SITE_SMTP_USER : '';
            $mail->Password = $smtpPass;
            $secure = defined('SITE_SMTP_SECURE') ? SITE_SMTP_SECURE : 'tls';
            $mail->SMTPSecure = $secure === 'ssl'
                ? \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS
                : \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = defined('SITE_SMTP_PORT') ? SITE_SMTP_PORT : 587;
            $mail->CharSet = 'UTF-8';
            $mail->setFrom($from, $fromName);
            $mail->addAddress($to);
            foreach ($cc as $c) {
                $mail->addCC($c);
            }
            $mail->addReplyTo($replyToEmail);
            $mail->isHTML(false);
            $mail->Subject = $subject;
            $mail->Body = $plainBody;
            $mail->send();
            return true;
        } catch (\Throwable $e) {
            error_log('[contact] SMTP: ' . $e->getMessage());
            return false;
        }
    }

    $headers = implode("\r\n", [
        'From: ' . $fromName . ' <' . $from . '>',
        'Reply-To: ' . $replyToEmail,
        ...($cc !== [] ? ['Cc: ' . implode(', ', $cc)] : []),
        'Content-Type: text/plain; charset=UTF-8',
        'X-Mailer: AquaIOT-Site/2.0',
    ]);

    return @mail($to, $subject, $plainBody, $headers);
}
