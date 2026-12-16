<?php
// Copy this file to app/config.php and fill in real values.
// app/config.php is gitignored — never commit real credentials.

return [
    'db' => [
        'host' => '127.0.0.1',
        'port' => 3306,
        'name' => 'nse_site',
        'user' => 'nse_user',
        'pass' => 'change-me',
        'charset' => 'utf8mb4',
    ],
    // Base URL with no trailing slash, e.g. https://www.nsecologicalservices.com or http://localhost:8000
    'base_url' => 'http://localhost:8000',
    // Preview/staging mode — set true only on a public test subdomain that is not the live site.
    // When true: shows a "Preview: this site is not live yet." banner on every public page,
    // forces <meta name="robots" content="noindex, nofollow"> and a Disallow-all robots.txt,
    // sends form notification emails to preview_email instead of the client's address
    // (leads still save to the Inbox), and disables GA4 even if a measurement ID is set.
    'preview_mode' => false,
    // Where form notification emails go while preview_mode is true. Ignored otherwise.
    'preview_email' => '',
    'mail' => [
        // Leave 'driver' as 'mail' to use PHP's mail() via the server's configured MTA.
        // Set to 'smtp' and fill in the rest to send through a WebX mailbox instead.
        'driver' => 'mail',
        'smtp_host' => '',
        'smtp_port' => 587,
        'smtp_user' => '',
        'smtp_pass' => '',
        'from_email' => 'contact@nsecologicalservices.com',
        'from_name' => 'NS Ecological Services',
    ],
];
