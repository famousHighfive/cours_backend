<?php
// Déclaration des variables
$username = $email = $age = $level = $degree = $university = $projects = $bio = "";

$usernameErr = $emailErr = $ageErr = $levelErr = $degreeErr = $universityErr = $projectsErr = $bioErr = "";

// toogle
$success = false;
$skills = $_POST['skills'] ?? [];

// Fonction de nettoyage
function test_input($data)
{
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Ajout de compétence
if (isset($_POST['add_skill'])) {
    $newSkill = trim($_POST['new_skill'] ?? "");

    if (!empty($newSkill) && !in_array($newSkill, $skills)) {
        $skills[] = $newSkill;
    }
}

// Au submit
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // USERNAME
    if (empty($_POST["username"])) {
        $usernameErr = "Le nom est requis";
    } else {
        $username = test_input($_POST["username"]);
    }

    // EMAIL
    if (empty($_POST["email"])) {
        $emailErr = "L'email est requis";
    } else {
        $email = test_input($_POST["email"]);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $emailErr = "Email invalide";
        }
    }

    // AGE
    if (empty($_POST["age"])) {
        $ageErr = "L'âge est requis";
    } else {
        $age = test_input($_POST["age"]);
        if (!is_numeric($age)) {
            $ageErr = "Âge invalide";
        }
    }

    // NIVEAU DEV
    if (empty($_POST["level"])) {
        $levelErr = "Le niveau est requis";
    } else {
        $level = test_input($_POST["level"]);
    }

    // DIPLOME
    if (empty($_POST["degree"])) {
        $degreeErr = "Le diplôme est requis";
    } else {
        $degree = test_input($_POST["degree"]);
    }

    // UNIVERSITÉ
    if (empty($_POST["university"])) {
        $universityErr = "L'université est requise";
    } else {
        $university = test_input($_POST["university"]);
    }

    // PROJETS
    if (empty($_POST["projets"])) {
        $projectsErr = "Les projets sont requis";
    } else {
        $projects = test_input($_POST["projets"]);
    }

    // BIO
    if (empty($_POST["bio"])) {
        $bioErr = "La bio est requise";
    } else {
        $bio = test_input($_POST["bio"]);
    }

    // SI TOUT EST OK
    if (
        empty($usernameErr) &&
        empty($emailErr) &&
        empty($ageErr) &&
        empty($levelErr) &&
        empty($degreeErr) &&
        empty($universityErr) &&
        empty($projectsErr) &&
        empty($bioErr)
    ) {
        // echo "<h2>Formulaire validé</h2>";
        $success = true;
        // Ici tu peux rediriger vers cv.php
    }
}

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GetYourCv</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <?php if (!$success): ?>
        <h1>Créer ton CV <br> Dév Web</h1>
        <form action="" method="POST">

            <fieldset>
                <h2>Infos personnelles</h2>

                <div>
                    <input type="text" name="username" placeholder="Your Name" value="<?= $username ?>">
                    <span style="color:red"><?= $usernameErr ?></span>
                </div>

                <div>
                    <input type="email" name="email" placeholder="Your Email" value="<?= $email ?>">
                    <span style="color:red"><?= $emailErr ?></span>
                </div>

                <div>
                    <input type="number" name="age" placeholder="Your Age" value="<?= $age ?>">
                    <span style="color:red"><?= $ageErr ?></span>
                </div>

            </fieldset>

            <fieldset>
                <h2>Compétences</h2>


                <div>
                    <input type="text" name="new_skill" placeholder="Nouvelle compétence" value="">
                    <button type="submit" name="add_skill">Ajouter</button>
                </div>


                <span style="color:red"><?= $skillsErr ?? '' ?></span>

                <!-- Affichage futur des checkbox -->
                <?php foreach ($skills as $skill): ?>
                    <div>
                        <label class="skill-item">
                            <input type="checkbox" name="skills[]" value="<?= $skill ?>" checked>
                            <span><?= $skill ?></span>
                        </label>
                    </div>
                <?php endforeach; ?>
            </fieldset>

            <fieldset>
                <h2>Niveau</h2>

                <div>
                    <select name="level">
                        <option value="">--Choisir--</option>
                        <option value="Junior" <?= ($level == "Junior") ? 'selected' : '' ?>>Junior</option>
                        <option value="Intermediaire" <?= ($level == "Intermediaire") ? 'selected' : '' ?>>Intermédiaire
                        </option>
                        <option value="Senior" <?= ($level == "Senior") ? 'selected' : '' ?>>Senior</option>
                    </select>
                    <span style="color:red"><?= $levelErr ?></span>
                </div>

            </fieldset>

            <fieldset>
                <h2>Parcours académique</h2>

                <div>
                    <select name="degree">
                        <option value="">--Choisir--</option>
                        <option value="brevet" <?= ($degree == "brevet") ? 'selected' : '' ?>>Brevet</option>
                        <option value="bac" <?= ($degree == "bac") ? 'selected' : '' ?>>Baccalauréat</option>
                        <option value="licence" <?= ($degree == "licence") ? 'selected' : '' ?>>Licence</option>
                        <option value="master" <?= ($degree == "master") ? 'selected' : '' ?>>Master</option>
                        <option value="doctorat" <?= ($degree == "doctorat") ? 'selected' : '' ?>>Doctorat</option>
                    </select>
                    <span style="color:red"><?= $degreeErr ?></span>
                </div>

                <div>
                    <input type="text" name="university" placeholder="Current University" value="<?= $university ?>">
                    <span style="color:red"><?= $universityErr ?></span>
                </div>

            </fieldset>

            <fieldset>
                <h2>Projet réalisés</h2>

                <textarea name="projets" rows="3" cols="30" placeholder="Your Projects"><?= $projects ?></textarea>
                <span style="color:red"><?= $projectsErr ?></span>

            </fieldset>

            <fieldset>
                <h2>Bio</h2>

                <textarea name="bio" rows="3" cols="30" placeholder="Your Bio"><?= $bio ?></textarea>
                <span style="color:red"><?= $bioErr ?></span>

            </fieldset>

            <div>
                <input type="submit" name="submit_cv" value="Generate CV">
            </div>

        </form>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="cv-container">

            <!-- LEFT -->
            <div class="cv-left">
                <h2><?= $username ?></h2>
                <p><?= $email ?></p>
                <p><?= $age ?> ans</p>

                <div class="skills">
                    <h3>Compétences</h3>

                    <?php foreach ($skills as $skill): ?>
                        <span class="skill"><?= $skill ?></span>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- RIGHT -->
            <div class="cv-right">

                <div class="cv-section">
                    <h3>Profil</h3>
                    <p><?= $bio ?></p>
                </div>

                <div class="cv-section">
                    <h3>Niveau</h3>
                    <span class="badge"><?= $level ?></span>
                </div>

                <div class="cv-section">
                    <h3>Formation</h3>
                    <p><strong>Niveau :</strong> <?= $degree ?></p>
                    <p><strong>Université :</strong> <?= $university ?></p>
                </div>

                <div class="cv-section">
                    <h3>Projets</h3>
                    <p><?= $projects ?></p>
                </div>

            </div>

        </div>
    <?php endif; ?>

</body>

</html>