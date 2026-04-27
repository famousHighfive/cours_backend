<?php
session_start();
if(!isset($_SESSION["username"])){
    header("Location: login.php");
    exit();
}

$connectedTime = date("H:i");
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
        <h1>Welcome <?php echo $_SESSION["username"]; ?> to the Home Page at <?php echo $_SESSION["timer"] ?></h1>
    </div>
    <?php include_once 'composables/footer.php'; ?>
</body>
</html>