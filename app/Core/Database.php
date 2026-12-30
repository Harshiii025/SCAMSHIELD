
<?php

class Database
{
    private static $connection = null;

    public static function getConnection($config)
    {
        if (self::$connection !== null) {
            return self::$connection;
        }

        $host = $config['host'];
        $port = $config['port'];
        $database = $config['database'];
        $charset = $config['charset'];

        $dsn = "mysql:host={$host};port={$port};dbname={$database};charset={$charset}";

        self::$connection = new PDO(
            $dsn,
            $config['username'],
            $config['password'],
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]
        );

        return self::$connection;
    }
}
