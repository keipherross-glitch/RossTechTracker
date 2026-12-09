<?php
/**
 * includes/config.local.php
 * Git-ignored. Delete this file to go back to local XAMPP.
 */
return [
    'host'   => 'YOUR-SERVICE-HOSTNAME.aivencloud.com',   // from the Aiven connection details
    'port'   => '22561',
    'name'   => 'defaultdb',
    'user'   => 'avnadmin',
    'pass'   => 'YOUR-NEW-PASSWORD',
    'ssl_ca' => __DIR__ . '/../certs/aiven-ca.pem',
];