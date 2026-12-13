<?php
// [PHP course slide __: Sessions]
session_start();

// [PHP course slide __: POST method]
$id = filter_var(
    $_POST['id'] ?? '',
    FILTER_VALIDATE_INT
);

// Verify that the requested ID exists.
if (
    $id === false ||
    $id < 1 ||
    !isset($_SESSION['persons']) ||
    $id > count($_SESSION['persons'])
) {

    $_SESSION['form_error'] = "ID invalide !";

    header('Location: formDelete.php');
    exit;
}

// [PHP course slide __: Array manipulation]
// Delete one person using their ID.
array_splice($_SESSION['persons'], $id - 1, 1);

// [PHP course slide __: header() redirection]
header('Location: index.php');
exit;
?>