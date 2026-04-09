<?php

if (!function_exists('hms_get_db_candidates')) {
    function hms_get_db_candidates()
    {
        $envName = getenv('HMS_DB_NAME');
        $candidates = array();

        if ($envName) {
            $candidates[] = $envName;
        }

        $candidates[] = 'myhmsdb';
        $candidates[] = 'hms';

        return array_values(array_unique(array_filter($candidates)));
    }
}

if (!function_exists('hms_ensure_schema')) {
    function hms_ensure_schema($connection)
    {
        static $schemaChecked = false;

        if ($schemaChecked) {
            return;
        }

        $schemaChecked = true;

        $columnQuery = mysqli_query($connection, "SHOW COLUMNS FROM appointmenttb LIKE 'payment'");
        if ($columnQuery && mysqli_num_rows($columnQuery) === 0) {
            @mysqli_query(
                $connection,
                "ALTER TABLE appointmenttb ADD COLUMN payment VARCHAR(20) NOT NULL DEFAULT 'Pay later' AFTER doctorStatus"
            );
        }
    }
}

if (!function_exists('hms_connect')) {
    function hms_connect()
    {
        static $connection = null;

        if ($connection instanceof mysqli) {
            return $connection;
        }

        $host = getenv('HMS_DB_HOST') ?: 'localhost';
        $user = getenv('HMS_DB_USER') ?: 'root';
        $pass = getenv('HMS_DB_PASS') ?: '';
        $lastError = 'Unable to connect to any configured database.';

        foreach (hms_get_db_candidates() as $database) {
            $candidate = @mysqli_connect($host, $user, $pass, $database);
            if ($candidate instanceof mysqli) {
                mysqli_set_charset($candidate, 'utf8mb4');
                hms_ensure_schema($candidate);
                $connection = $candidate;
                return $connection;
            }

            $lastError = mysqli_connect_error();
        }

        die('Database connection failed: ' . $lastError);
    }
}

if (!function_exists('hms_escape')) {
    function hms_escape($connection, $value)
    {
        return mysqli_real_escape_string($connection, trim((string) $value));
    }
}
?>
