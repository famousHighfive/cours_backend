<?php
session_start();
if(!isset($_SESSION["username"])){
    header("Location: login.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include_once 'composables/header.php'; ?>
    <div class="page-content">
        <h1>Welcome to the About Page</h1>
        <p>This is the about page content. Here I can show you what this website is about.</p>
    </div>
    <?php include_once 'composables/footer.php'; ?>
</body>
</html>