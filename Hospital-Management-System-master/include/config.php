<?php
require_once __DIR__ . '/db.php';

define('DB_SERVER', getenv('HMS_DB_HOST') ?: 'localhost');
define('DB_USER', getenv('HMS_DB_USER') ?: 'root');
define('DB_PASS', getenv('HMS_DB_PASS') ?: '');
define('DB_NAME', getenv('HMS_DB_NAME') ?: 'myhmsdb');

$con = hms_connect();
?>
