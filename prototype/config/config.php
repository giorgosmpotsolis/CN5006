<?php
declare(strict_types=1);

/**
 * Global application configuration, database credentials, role constants,
 * coursework registration codes, secure session setup, and localization bootstrap.
 */

define('APP_NAME', 'Δημοτική Βιβλιοθήκη Δήμου Αθηναίων');

// Database connection settings (MySQL / MariaDB)
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'municipal_library');
define('DB_USER', 'root');
define('DB_PASS', 'ServBay.dev');
define('DB_CHARSET', 'utf8mb4');

// Coursework special registration codes (ASCII Latin characters)
define('CODE_MEMBER', 'MEMB2026');
define('CODE_LIBRARIAN', 'LIBR2026');

// Role identifiers matching the `roles` database table
define('ROLE_MEMBER', 1);
define('ROLE_LIBRARIAN', 2);

if (session_status() === PHP_SESSION_NONE) {
    session_start([
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax',
        'use_strict_mode' => true,
    ]);
}

require_once __DIR__ . '/../classes/Translator.php';
Translator::handleLanguageSwitch();
$translator = new Translator();
