<?php

require_once 'connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = trim($_POST['Title'] ?? '');
    $page = trim($_POST['page'] ?? '');
  

    

    $sql = "INSERT INTO students
            (Title,page)
            VALUES (?, ?)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $Title,
        $page,
        
    ]);

    header("Location: index.php");
    exit;

}

?>

