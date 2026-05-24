<?php

namespace App\Core;

class Mail
{
    public static function send(string $to, string $subject, string $body): bool
    {
        $from     = (string) Config::get('app.mail.from_address');
        $fromName = (string) Config::get('app.mail.from_name');

        $headers = [];
        $headers[] = 'From: ' . $fromName . ' <' . $from . '>';
        $headers[] = 'MIME-Version: 1.0';
        $headers[] = 'Content-Type: text/html; charset=UTF-8';

        $log = sprintf("[%s] TO: %s | SUBJECT: %s\n%s\n\n", date('c'), $to, $subject, $body);
        @file_put_contents(BASE_PATH . '/storage/logs/mail.log', $log, FILE_APPEND);

        if (function_exists('mail') && Config::get('app.env') === 'production') {
            return @mail($to, $subject, $body, implode("\r\n", $headers));
        }
        return true;
    }
}
