<?php

require_once 'config.php';

try {

    $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=$charset";

    $pdo = new PDO($dsn, $username, $password);

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {

    die("Connection failed: " . $e->getMessage());

}

?>
