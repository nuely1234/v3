<?php

$host = 'localhost';
$user = 'root';
$password = '';
$db = 'lanchonete';

try {
    $pdo = new PDO("mysql:host=$host; dbname=$db", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erro na conexão: " . $e->getMessage());
}
?>