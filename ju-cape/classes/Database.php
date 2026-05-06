<?php
// classes/Database.php
class Database {
    private static $instance = null;
    private $conn;

    private $host     = 'sql105.infinityfree.com';
    private $dbname   = 'if0_41846997_jucapeml';
    private $username = 'if0_41846997';
    private $password = 'DrCCUYudRdnt';

    private function __construct() {
        try {
            $this->conn = new PDO(
                "mysql:host={$this->host};dbname={$this->dbname};charset=utf8mb4",
                $this->username,
                $this->password,
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]
            );
        } catch (PDOException $e) {
            die('<div style="font-family:monospace;padding:20px;background:#fee;border:1px solid red;">
                <b>Database Connection Error:</b><br>' . htmlspecialchars($e->getMessage()) . '
                </div>');
        }
    }

    public static function getInstance(): self {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getConnection(): PDO {
        return $this->conn;
    }
}
