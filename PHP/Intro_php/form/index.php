<?php 

$tab = range(1, 50);

echo "<ol>";
foreach ($tab as $key) {
    echo "<li>Je suis $key</li>";
    }
    echo "</ol>";












?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form PHP</title>
</head>
<body>
    <h1>Traitement de formulaire en PHP</h1>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
        <div>Name: <input type="text" name="name"></div>
        <div>E-mail: <input type="email" name="email"></div>
        <div>Website: <input type="text" name="website" ></div>
        <div>Comment: <textarea name="comment" rows="5" cols="40" ></textarea></div>
        <div>
            <input type="radio" name="gender" value="female">Female
            <input type="radio" name="gender" value="male">Male
        </div>
        <input type="submit">
    </form>
</body>
</html>