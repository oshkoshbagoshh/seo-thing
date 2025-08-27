<?php
namespace App\Services;

class MailService
{
    public static function send(string $to, string $subject, string $html, string $from = null): bool
    {
        $from = $from ?: (getenv('MAIL_FROM_ADDRESS') ?: 'noreply@example.com');
        $headers = [];
        $headers[] = 'MIME-Version: 1.0';
        $headers[] = 'Content-type: text/html; charset=UTF-8';
        $headers[] = 'From: ' . $from;
        $ok = @mail($to, $subject, $html, implode("\r\n", $headers));

        // Also log the attempt
        try {
            $logger = LoggerFactory::getLogger();
            $logger->info('Mail send attempted', [
                'to' => $to,
                'subject' => $subject,
                'ok' => $ok,
            ]);
        } catch (\Throwable) {
            // ignore
        }
        return (bool)$ok;
    }
}
