<?php
function getPDO() {
    $host = "localhost";       
    $dbname = "book_store";           
    $user = "root";            
    $password = "";      
    $port = 3306;              

    $dsn = "mysql:host=$host;dbname=$dbname;port=$port;charset=utf8";

    try {
        $pdo = new PDO($dsn, $user, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]);
        return $pdo;
    } catch (PDOException $e) {
        die("Erreur de connexion à la base : " . $e->getMessage());
    }
}

$pdo = getPDO(); 
