<?php
class DatabasePDO
{
    private static string $host = "localhost";
    private static int $port = 3306;
    private static string $database = "nguyenthitouyen_mydb1";
    private static string $username = "root";
    private static string $password = "";

    public static function getConnection(): PDO
    {
        $dsn = "mysql:host=" . self::$host
             . ";port=" . self::$port
             . ";dbname=" . self::$database
             . ";charset=utf8mb4";

        $conn = new PDO($dsn, self::$username, self::$password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

        return $conn;
    }
}
