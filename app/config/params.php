<?php

$appUri = getenv('YII_APP_URI');

return [
    'appUri' => $appUri ? $appUri : 'http://localhost:8080',
    'adminEmail' => 'admin@example.com',
    'senderEmail' => 'noreply@example.com',
    'senderName' => 'Example.com mailer',
];
