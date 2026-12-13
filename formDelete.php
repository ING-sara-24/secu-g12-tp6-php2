<?php
// [PHP course slide __: Sessions]
session_start();

$error = $_SESSION['form_error'] ?? '';
unset($_SESSION['form_error']);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Supprimer une personne</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="form-container">

    <h2>Supprimer une personne</h2>

    <?php if ($error !== '') { ?>
        <p class="error">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php } ?>

    <form action="deletePerson.php" method="POST">

        <label>ID:</label>

        <input type="number"
               name="id"
               min="1"
               required>

        <div class="form-buttons">

            <button type="submit" class="btn-del">
                Supprimer
            </button>

            <a href="index.php" class="btn-cancel">
                Annuler
            </a>

        </div>

    </form>

</div>

</body>
</html>