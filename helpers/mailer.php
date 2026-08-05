<?php
function send_notification_email(string $to, string $subject, string $body): bool {
    $config = require BASE_PATH . '/config/config.php';
    $headers = 'From: ' . $config['mail_from'] . "\r\nContent-Type: text/plain; charset=UTF-8";
    return mail($to, $subject, $body, $headers);
}
