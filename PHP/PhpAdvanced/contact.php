<?php
//Pour lire le contenu d'un fichier texte
// echo readfile("note.txt");
 
// Ouvrir le fichier en mode lecture
// $myfile = fopen("note.txt", "r") or die("Error: Unable to open file!");
// Lire le contenu du fichier et l'afficher
// echo fread($myfile, filesize("note.txt"));
 
// Lire une seule ligne du fichier
// echo fgets($myfile);
 
// Lire le fichier ligne par ligne
// while(!feof($myfile)){
    //     echo fgets($myfile) . "<br>";
    // }
   
    // Lire le fichier caractère par caractère
    // while(!feof($myfile)){
        //     echo fgetc($myfile) . "<br>";
        // }
 
        // creer un nouveau fichier
// $myfile = fopen("test.txt", "w") or die("Unable to open file!");
// $val = "Famous is writing in the file ! \n";
// fwrite($myfile, $val);
// $val = "Second paragraph in the file...";
// fwrite($myfile, $val);
// $myfile = fopen("test.txt", "a") or die("Unable to open file");
// $val = "\nAm the third sentence";
// fwrite($myfile, $val);
 
// $myfile = fopen("test.txt", "w") or die("Unable to open file!");
// $val = "Brunel is writing in the file ! \n";
// fwrite($myfile, $val);
// $val = "Second paragraph in the file...";
// fwrite($myfile, $val);
 
// $test = fopen("test.txt", "r");
// echo fread($test, filesize("test.txt"));
 
 
// Fermer le fichier
// fclose($myfile);
 
 
 
 
 
 
 
?>
 
 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include_once 'composables/header.php'; ?>
 
    <div class="container">
        <h1>Contactez-nous</h1>
        <p>Pour toute question ou demande d'informationitez pas à nous contacter via le formulaire ci-dessous.</p>
 
        <form action="upload.php" method="POST" enctype="multipart/form-data" >
            <div>
                <input type="file" name="fileToUpload" id="fileToUpload" >
            </div>
            <input type="submit" value="Upload Image" name="submit">
        </form>
 
 
        <!-- <form action="upload.php" method="POST" >
            <div>
                <label for="name">Nom:</label>
                <input type="text" id="name" name="name" required>
            </div>
            <div>
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div>
                <label for="message">Message:</label>
                <textarea id="message" name="message" required></textarea>
            </div>
            <input type="submit" value="Envoyer">
        </form> -->
    </div>
    <?php include_once 'composables/footer.php'; ?>
</body>
</html>
 