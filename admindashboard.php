<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
$message = "";

$nom = $_SESSION['nom'];
$email = $_SESSION['email'];

?>

<!DOCTYPE html>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
</head>
<body>
    <h1>Dashboard</h1>

    <p><?= htmlspecialchars($message) ?></p>

    <p><strong>Nom :</strong> <?= $nom ?></p>
    <p><strong>Email :</strong> <?= $email ?></p>

    <hr> 

    <p>Bienvenue <?= $nom ?>, votre adresse mail est <strong><?= $email ?></strong>.</p>

</body>
</html>