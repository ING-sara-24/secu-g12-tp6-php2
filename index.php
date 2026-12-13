<?php
// [PHP course slide __: Sessions]
session_start();

// [PHP course slide __: Conditions and arrays]
// Initialize the persons array only for the first visit.
if (!isset($_SESSION['persons'])) {
    $_SESSION['persons'] = [
        ["nom" => "nom1", "prenom" => "prenom1", "points" => 5],
        ["nom" => "nom2", "prenom" => "prenom2", "points" => 10],
        ["nom" => "nom3", "prenom" => "prenom3", "points" => 15]
    ];
}

// Retrieve the persons array from the session.
$persons = $_SESSION['persons'];

// [PHP course slide __: count() and foreach]
// Calculate the number of persons and total points.
$lignes = count($persons);
$points = 0;

foreach ($persons as $person) {
    $points += $person['points'];
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>CRUD Persons</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div id="table_container">

    <table>

        <thead>
            <tr>
                <th class="col_number">N°</th>
                <th class="col_text">Nom</th>
                <th class="col_text">Prénom</th>
                <th class="col_number">Points</th>
                <th class="col_chkbox">Select</th>
            </tr>
        </thead>

        <tbody>

            <?php
            // [PHP course slide __: foreach loop]
            // Display each person dynamically.

            foreach ($persons as $index => $person) {
            ?>

                <tr class="row">

                    <td class="col_number">
                        <?= $index + 1 ?>
                    </td>

                    <td class="col_text">
                        <?= htmlspecialchars($person['nom']) ?>
                    </td>

                    <td class="col_text">
                        <?= htmlspecialchars($person['prenom']) ?>
                    </td>

                    <td class="col_number">
                        <?= $person['points'] ?>
                    </td>

                    <td class="col_chkbox">
                        <input type="checkbox">
                    </td>

                </tr>

            <?php
            }
            ?>

        </tbody>

        <tfoot>
            <tr>
                <td colspan="2" id="p1">
                    <?= $lignes ?> ligne(s)
                </td>

                <td colspan="3" id="p3">
                    Total point(s)= <?= $points ?>
                </td>
            </tr>
        </tfoot>

    </table>

    <div id="container_btn">

        <a href="dataJson.php" class="btn-consol">
            Console Tableau
        </a>

        <a href="formDelete.php" class="btn-del">
            Supprimer
        </a>

        <a href="formAdd.php" class="btn-add">
            Ajouter
        </a>

    </div>

</div>

</body>
</html>