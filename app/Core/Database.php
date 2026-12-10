<?php
declare(strict_types=1);
namespace App\Core;
use PDO;

class Database 
{
    private static ?Database $instance = null;
    private PDO $connexion;

    private function __construct()
    {
        $host = 'localhost';
        $dbname = 'capsule_temporelle';
        $user = 'root';
        $pass = 'root';
        $charset = 'utf8mb4';
        $port = 3306;

        $dsn = "mysql:host=$host;dbname=$dbname;charset=$charset;port=$port";
        $this->connexion = new PDO($dsn, $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);
    }

    public static function getInstance(): Database
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getConnexion(): PDO
    {
        return $this->connexion;
    }
}