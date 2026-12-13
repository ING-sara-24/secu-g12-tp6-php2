<?php
// [PHP course slide __: Sessions]
session_start();

// Display an error if the submitted form was invalid.
$error = $_SESSION['form_error'] ?? '';
unset($_SESSION['form_error']);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter une personne</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="form-container">

    <h2>Ajouter une personne</h2>

    <?php if ($error !== '') { ?>
        <p class="error">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php } ?>

    <form action="addPerson.php" method="POST">

        <label>Nom:</label>
        <input type="text"
               id="form_nom"
               name="nom"
               required><br></br>

        <label>Prénom:</label>
        <input type="text"
               id="form_prenom"
               name="prenom"
               required><br></br>

        <label>Points:</label>
        <input type="number"
               id="form_points"
               name="points"
               min="0"
               required><br></br>

        <div class="form-buttons">

            <button type="submit" class="btn-add">
                Ajouter
            </button>

            <a href="index.php" class="btn-cancel">
                Annuler
            </a>

        </div>

    </form>

</div>

</body>
</html>