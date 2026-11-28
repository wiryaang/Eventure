
<?php

class Database {

    private $host;
    private $port;
    private $database;
    private $username;
    private $password;

    public function __construct() {

        // Railway credentials when deployed.
        // Local MAMP credentials when running locally.
        $this->host = getenv("MYSQLHOST") ?: "localhost";
        $this->port = getenv("MYSQLPORT") ?: "3306";
        $this->database = getenv("MYSQLDATABASE") ?: "eventure_db";
        $this->username = getenv("MYSQLUSER") ?: "root";
        $this->password = getenv("MYSQLPASSWORD") ?: "root";
    }

    public function connect() {

        try {

            $connection = new PDO(
                "mysql:host={$this->host};port={$this->port};dbname={$this->database};charset=utf8mb4",
                $this->username,
                $this->password
            );

            $connection->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

            return $connection;

        } catch (PDOException $e) {

            die("Database connection failed: " . $e->getMessage());

        }
    }
}

?>
