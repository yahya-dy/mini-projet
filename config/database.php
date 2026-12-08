<?php 
    class ConnexionBDD{
        private const DSN = 'mysql:host=localhost;dbname=gestion_stock_db;charset=utf8mb4';
        private const USER = 'root';
        private const PASS = '';
        private static ?PDO $pdo = null;

        private function __construct() {}

        public static function getInstance(): PDO{
            if (self::$pdo === null) {
                try {
                    self::$pdo = new PDO(self::DSN, self::USER, self::PASS, [
                        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        PDO::ATTR_EMULATE_PREPARES   => false,
                    ]);
                } catch (PDOException $e) {
                    error_log('Connexion BDD : ' . $e->getMessage());
                    http_response_code(500);
                    exit('Service temporairement indisponible.');
                }
            }
            return self::$pdo;
        }
    }
    function e(?string $val): string{
        return htmlspecialchars($val ?? '', ENT_QUOTES, 'UTF-8');
    }
?>