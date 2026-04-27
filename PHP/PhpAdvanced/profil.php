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
        <h1>🟢Session de : <?php echo $_SESSION["username"]; ?></h1>
        <p>Profil : <?php echo $_SESSION["profil"]; ?></p>
        <img src="https://www.w3schools.com/w3images/avatar2.png" alt="Avatar">
        <p>This is your profile page bro</p>
        <p>Today is <?php echo date("l-d-m-Y") ?> and it's <?php echo date("H:i") ?> o'clock.</p>
    </div>
    <?php include_once 'composables/footer.php'; ?>
</body>
</html>