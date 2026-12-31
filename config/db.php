<?php 
require_once __DIR__ . "/db.local.php";
    function db() : PDO 
        {
            static $pdo = null;
            if($pdo === null){
                $host = 'localhost'; 
                $dbname = 'kari';
                $user = 'root';
                $pswrd = is_file(__DIR__ . '/db.local.php') ? require __DIR__ . '/db.local.php' : "" ;
                $dsn = 'mysql:host=' . $host . ';dbname=' . $dbname . ';charset=utf8mb4' ;
                try{
                    $pdo = new PDO($dsn, $user, $pswrd, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,]);
                }
                catch(PDOException $exception) {
            http_response_code(503);
            exit('Connexion à la base de données indisponible. Veuillez réessayer plus tard.');
        }
    }
            return $pdo;
        }
    function e(string $value): string
        {
            return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        }
    function redirect(string $url): void
        {
            header('Location: ' . $url);
            exit;
        }
        