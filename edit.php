<?php 

require_once 'connect.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    die("Invalid student ID.");
}

$stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$id]);

$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    die("Student not found.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $Title = trim($_POST['Title'] ?? '');
    $page = trim($_POST['page'] ?? '');
    

    

    $sql = "UPDATE students
            SET Title = ?,
                page = ?,
              

    $stmt = $pdo->prepare($sql);


    header("Location: index.php");
    exit;

}

?>

