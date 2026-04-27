<?php
$target_dir = "uploads/";
$target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
$uploadOk = 1;
$imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
 
if(isset($_POST["submit"])){
    $check = getimagesize($_FILES["fileToUpload"]["tmp_name"]);
    echo "File is an image" . $check["mime"] . ".";
    $uploadOk = 1;
}else{
    echo "File is not an image.";
    $uploadOk = 0;
}
 
    // 2. Action de téléchargement (C'est cette partie qu'il vous manque !)
    if ($uploadOk == 1) {
        // move_uploaded_file déplace le fichier du dossier temporaire vers votre dossier "uploads"
        if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
            echo "Le fichier ". htmlspecialchars(basename($_FILES["fileToUpload"]["name"])). " a été téléchargé avec succès.";
        } else {
            echo "Désolé, une erreur est survenue lors de l'écriture du fichier sur le serveur.";
        }
    }
?>
 