<?php
require_once 'connect.php';


?>

<!DOCTYPE html>
<html>
<head>
    <title>exam_books</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<h1>doomsday</h1>



<form action="create.php" method="POST">

    <label>Title:</label>
    <input type="text" name="Title" required>

    <label>page:</label>
    <input type="text" name="page" required>

    

    <button type="submit">search</button>

</form>



</body>
</html>
