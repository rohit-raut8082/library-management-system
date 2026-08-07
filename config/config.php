<?php

/*
 * Start one PHP session for the application.
 * auth_check.php will not start it again if it is already active.
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$isLocal = ($_SERVER['HTTP_HOST'] ?? '') === 'localhost';

if ($isLocal) {
    define("BASE_URL", "http://localhost/projects/library-management-system/");
    define("DIR_URL", $_SERVER['DOCUMENT_ROOT'] . "/projects/library-management-system/");

    define("SERVER_NAME", "localhost");
    define("USER_NAME", "root");
    define("PASSWORD", "");
    define("DATABASE", "lms_db");
} else {
    /*
     * Update these values for your hosting environment before deployment.
     * BASE_URL must end with a slash.
     */
    define("BASE_URL", "https://.../");
    define("DIR_URL", __DIR__ . "/../");

    define("SERVER_NAME", "your-database-host");
    define("USER_NAME", "your-database-user");
    define("PASSWORD", "your-database-password");
    define("DATABASE", "your-database-name");
}

/* Sender address used by the password reset email. */


/**
 * Escape output before rendering user/database-controlled text in HTML.
 */
function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
