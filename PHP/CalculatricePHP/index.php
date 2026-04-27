<?php
$firstNumber = $secondNumber = $operator = "";
$firstNumberErr = $secondNumberErr = $operatorErr = "";
$res = "";

function test_input($data){
    return htmlspecialchars(stripslashes(trim($data)));
}

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $operator = $_POST["operator"] ?? "";

    // FIRST NUMBER (toujours requis)
    if(empty($_POST["firstNumber"])){
        $firstNumberErr = "Requis";
    } else {
        $firstNumber = test_input($_POST["firstNumber"]);
        if(!is_numeric($firstNumber)) $firstNumberErr = "Invalide";
    }

    // SECOND NUMBER (pas requis pour sqrt)
    if($operator !== "sqrt"){
        if(empty($_POST["secondNumber"])){
            $secondNumberErr = "Requis";
        } else {
            $secondNumber = test_input($_POST["secondNumber"]);
            if(!is_numeric($secondNumber)) $secondNumberErr = "Invalide";
        }
    }

    // OPERATOR
    if(empty($operator)){
        $operatorErr = "Choisir une opération";
    }

    // CALCUL
    if(empty($firstNumberErr) && empty($secondNumberErr) && empty($operatorErr)){

        $n1 = (float)$firstNumber;
        $n2 = (float)$secondNumber;

        switch ($operator) {
            case '+': $res = $n1 + $n2; break;
            case '-': $res = $n1 - $n2; break;
            case '*': $res = $n1 * $n2; break;

            case '/':
                $res = ($n2 == 0) ? "Division par 0" : $n1 / $n2;
                break;

            case '%':
                $res = ($n2 == 0) ? "Modulo par 0" : $n1 % $n2;
                break;

            case '^':
                $res = pow($n1, $n2);
                break;

            case 'sqrt':
                if($n1 < 0){
                    $res = "Racine impossible (nombre négatif)";
                } else {
                    $res = sqrt($n1);
                }
                break;

            default:
                $res = "Opération invalide";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PhpCalc</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Famous-PHP-Calculator</h1>
    </header>
    <main>
<form method="POST">

    <div>
        <input type="number" step="any" name="firstNumber"
               value="<?= $firstNumber ?>" placeholder="Nombre 1">
        <span style="color:red"><?= $firstNumberErr ?></span>
    </div>

    <div>
        <select name="operator" id="operator">
            <option value="">--Choisir--</option>
            <option value="+" <?= ($operator=="+")?'selected':'' ?>>+</option>
            <option value="-" <?= ($operator=="-")?'selected':'' ?>>-</option>
            <option value="*" <?= ($operator=="*")?'selected':'' ?>>*</option>
            <option value="/" <?= ($operator=="/")?'selected':'' ?>>/</option>
            <option value="%" <?= ($operator=="%")?'selected':'' ?>>%</option>
            <option value="^" <?= ($operator=="^")?'selected':'' ?>>^</option>
            <option value="sqrt" <?= ($operator=="sqrt")?'selected':'' ?>>√</option>
        </select>
        <span style="color:red"><?= $operatorErr ?></span>
    </div>

    <div id="secondField">
        <input type="number" step="any" name="secondNumber"
               value="<?= $secondNumber ?>" placeholder="Nombre 2">
        <span style="color:red"><?= $secondNumberErr ?></span>
    </div>

    <div>
        <input type="submit" value="Calculer">
    </div>

</form>

<?php if($res !== ""): ?>
    <h2>Résultat : <?= $res ?></h2>
<?php endif; ?>
    </main>

    <script src="/script.js"></script>
</body>
</html>