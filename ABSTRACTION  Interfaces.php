<?php

// Interface - pure abstraction (PHP 8.1+ allows constants and method implementations)
interface DatabaseConnection
{
    public function connect();
    public function query($sql);
    public function disconnect();

    // Static method in interface (PHP 8.1+)
    public static function getDriverName();

    // Default method implementation (PHP 8.1+)
    public function ping();
}

interface Loggable
{
    public function log($message);
}

// Class implementing multiple interfaces
class MySQLConnection implements DatabaseConnection, Loggable
{
    private $connection;

    public function connect()
    {
        $this->connection = "MySQL connection established";
        // log work the first
        $this->log("Connected to MySQL");
        return $this->connection;
    }

    public function query($sql)
    {
        $this->log("Executing query: $sql");
        return "MySQL Query Result: $sql";
    }

    public function disconnect()
    {
        $this->log("Disconnected from MySQL");
        $this->connection = null;
    }

    public function log($message)
    {
        echo "[MySQL LOG]: $message\n";
    }

    public static function getDriverName()
    {
        return "MySQL Driver";
    }

    public function ping()
    {
        return "Pinging MySQL database...";
    }
}

// Usage
$db = new MySQLConnection();
echo $db->connect();
echo "<br/>";
echo $db->query("SELECT * FROM users");
echo "<br/>";
echo $db->ping();  // Default method from interface
echo "<br/>";
// cus static function use ::
echo MySQLConnection::getDriverName();
