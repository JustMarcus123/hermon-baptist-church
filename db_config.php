<?php


class SimpleDBConfig
{
    protected static $primary_db = "houin_db";
    protected static $username = "root";
    protected static $passwd = "";

    public static function getConnection()
    {
        $conn = new mysqli("localhost", self::$username, self::$passwd, self::$primary_db);

        if ($conn->connect_error) {
            die("❌ Connection failed: " . $conn->connect_error);
        } else {
            echo "✅ Connected successfully!";
        }

        return $conn;
    }
}
