<?php
// [PHP course slide __: Sessions]
session_start();

// Retrieve the current data.
$persons = $_SESSION['persons'] ?? [];

// [PHP course slide __: count() and array_sum()]
$lignes = count($persons);

$points = 0;

foreach ($persons as $person) {
    $points += $person['points'];
}

// [PHP course slide __: json_encode()]
// Convert the three variables into JSON.
$data = [
    "data" => $persons,
    "lignes" => $lignes,
    "points" => $points
];

$json = json_encode(
    $data,
    JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Console Tableau</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="form-container">

    <h2>Contenu du tableau (JSON)</h2>

    <pre class="json-output"><?=
        htmlspecialchars($json, ENT_QUOTES, 'UTF-8')
    ?></pre>

    <a href="index.php" class="btn-add">
        Retour
    </a>

</div>

</body>
</html>