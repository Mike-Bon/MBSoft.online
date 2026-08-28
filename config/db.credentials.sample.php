<?php
/**
 * MBSoft — database credentials template.
 *
 * Copy this file to `db.credentials.php` (same folder) and fill in the values
 * from your Hostinger hPanel → Databases → MySQL Databases screen.
 *
 * `db.credentials.php` holds real secrets — never commit it to version control
 * or expose it outside the /config directory.
 */
return [
    'host'     => 'localhost',        // Hostinger MySQL host, e.g. 'srv123.hostinger.com' or 'localhost'
    'name'     => 'u123456789_mbsoft', // database name
    'user'     => 'u123456789_admin',  // database user
    'password' => 'CHANGE_ME',
    'charset'  => 'utf8mb4',
];
