<?php

    // Shared DB connection for the GAI Payment Dashboard action scripts.
    // Reads DATABASE_URL from the site's .env.local (or .env), the same
    // connection Contao itself uses, so no credentials live in this package.
    //
    // Usage:  $dbh = require __DIR__ . '/db.php';

    // This file is only meant to be included, never requested directly
    if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) {
        http_response_code(404);
        exit;
    }

    // Site root is one level above the web root (public_html/web -> public_html)
    $site_root = dirname($_SERVER['DOCUMENT_ROOT']);

    // .env.local overrides .env, same order Contao/Symfony uses
    $database_url = null;
    foreach (['.env.local', '.env'] as $env_file) {
        $path = $site_root . '/' . $env_file;
        if (!is_readable($path)) {
            continue;
        }
        foreach (file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
            if (preg_match('/^\s*DATABASE_URL\s*=\s*(.+?)\s*$/', $line, $match)) {
                $database_url = trim($match[1], "\"'");
                break 2;
            }
        }
    }

    if (!$database_url) {
        die("Connection failed: DATABASE_URL not found");
    }

    // DATABASE_URL is URL-encoded, e.g. mysql://user:pass@localhost:3306/dbname
    $db = parse_url($database_url);

    $dbh = new mysqli(
        $db['host'] ?? 'localhost',
        urldecode($db['user'] ?? ''),
        urldecode($db['pass'] ?? ''),
        ltrim($db['path'] ?? '', '/'),
        $db['port'] ?? 3306
    );

    if ($dbh->connect_error) {
        die("Connection failed: " . $dbh->connect_error);
    }

    return $dbh;