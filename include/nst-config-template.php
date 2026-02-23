<?php
/*********************************************************************
    nst-config-template.php

    Production-ready configuration template for Legend IT Helpdesk
    
    SETUP INSTRUCTIONS:
    1. Copy this file to nst-config.php
    2. Set environment variables in your deployment (AWS, Docker, etc.)
    3. Or create .env file for local development
    
    Legend IT Helpdesk Team
    Copyright (c) 2026 Legend Holding Group
    IT Department - Legend Holding Group
    System Owner: Noha Shekib, CTO

    Released under the GNU General Public License WITHOUT ANY WARRANTY.
    See LICENSE.TXT for details.
**********************************************************************/

#Disable direct access.
if(!strcasecmp(basename($_SERVER['SCRIPT_NAME']),basename(__FILE__)) || !defined('INCLUDE_DIR'))
    die('kwaheri rafiki!');

// Load environment variables from .env file if exists (for local development)
if (file_exists(dirname(dirname(__FILE__)) . '/.env')) {
    $lines = file(dirname(dirname(__FILE__)) . '/.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) continue;
        list($name, $value) = explode('=', $line, 2);
        $name = trim($name);
        $value = trim($value);
        if (!array_key_exists($name, $_SERVER) && !array_key_exists($name, $_ENV)) {
            putenv(sprintf('%s=%s', $name, $value));
            $_ENV[$name] = $value;
            $_SERVER[$name] = $value;
        }
    }
}

// Helper function to get environment variable with fallback
function env($key, $default = null) {
    $value = getenv($key);
    if ($value === false) {
        return $default;
    }
    // Handle boolean strings
    switch (strtolower($value)) {
        case 'true':
        case '(true)':
            return true;
        case 'false':
        case '(false)':
            return false;
        case 'null':
        case '(null)':
            return null;
    }
    return $value;
}

#Install flag
define('OSTINSTALLED', env('OSTINSTALLED', FALSE));
if(OSTINSTALLED!=TRUE){
    if(!file_exists(ROOT_DIR.'setup/install.php')) die('Error: Contact system admin.');
    header('Location: '.ROOT_PATH.'setup/install.php');
    exit;
}

# Encrypt/Decrypt secret key
# CRITICAL: Generate unique random string for production!
# Generate with: openssl rand -base64 32
define('SECRET_SALT', env('SECRET_SALT', ''));

#Default admin email. Used only on db connection issues and related alerts.
define('ADMIN_EMAIL', env('ADMIN_EMAIL', 'admin@example.com'));

# Database Options
# ====================================================
define('DBTYPE', env('DB_TYPE', 'mysql'));
define('DBHOST', env('DB_HOST', 'localhost'));
define('DBNAME', env('DB_NAME', ''));
define('DBUSER', env('DB_USER', ''));
define('DBPASS', env('DB_PASSWORD', ''));

# Database TCP/IP Connect Timeout (default: 3 seconds)
if (env('DB_CONNECT_TIMEOUT')) {
    define('DBCONNECT_TIMEOUT', env('DB_CONNECT_TIMEOUT'));
}

# Table prefix
define('TABLE_PREFIX', env('DB_TABLE_PREFIX', 'hd_'));

#
# SSL Options for MySQL
# ---------------------------------------------------
if (env('DB_SSL_CA')) {
    define('DBSSLCA', env('DB_SSL_CA'));
}
if (env('DB_SSL_CERT')) {
    define('DBSSLCERT', env('DB_SSL_CERT'));
}
if (env('DB_SSL_KEY')) {
    define('DBSSLKEY', env('DB_SSL_KEY'));
}

#
# Mail Options
# ===================================================
if (env('MAIL_EOL')) {
    define('MAIL_EOL', env('MAIL_EOL'));
}

#
# HTTP Server Options
# ===================================================
if (env('ROOT_PATH')) {
    define('ROOT_PATH', env('ROOT_PATH'));
}

# Trusted Proxies (for load balancers)
define('TRUSTED_PROXIES', env('TRUSTED_PROXIES', ''));

# Local Networks
define('LOCAL_NETWORKS', env('LOCAL_NETWORKS', '127.0.0.0/24'));

#
# Session Options
# ===================================================
define('SESSION_SESSID', env('SESSION_SESSID', 'OSTSESSID'));

# Session Backend
if (env('SESSION_BACKEND')) {
    define('SESSION_BACKEND', env('SESSION_BACKEND'));
}
if (env('MEMCACHE_SERVERS')) {
    define('MEMCACHE_SERVERS', env('MEMCACHE_SERVERS'));
}

# Validation
if (OSTINSTALLED && (empty(DBNAME) || empty(DBUSER) || empty(SECRET_SALT))) {
    die('ERROR: Database configuration incomplete. Please set environment variables.');
}
?>
