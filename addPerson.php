<?php
// [PHP course slide __: Sessions]
session_start();

// [PHP course slide __: POST method]
// Retrieve information submitted by the form.
$nom = trim($_POST['nom'] ?? '');
$prenom = trim($_POST['prenom'] ?? '');
$points = filter_var(
    $_POST['points'] ?? '',
    FILTER_VALIDATE_INT
);

// [PHP course slide __: Conditions]
// Verify that all fields contain valid information.
if ($nom === '' || $prenom === '' ||
    $points === false || $points < 0) {

    $_SESSION['form_error'] = "Formulaire incomplet ou invalide !";

    header('Location: formAdd.php');
    exit;
}

// Make sure the persons array exists.
if (!isset($_SESSION['persons'])) {
    $_SESSION['persons'] = [];
}

// [PHP course slide __: Associative arrays]
// Insert the new person into the session array.
$_SESSION['persons'][] = [
    "nom" => $nom,
    "prenom" => $prenom,
    "points" => $points
];

// [PHP course slide __: header() redirection]
// Return to the main page.
header('Location: index.php');
exit;
?>