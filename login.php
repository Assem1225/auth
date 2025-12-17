<?php 
ini_set('display_errors', 1);
error_reporting(E_ALL);

include 'app.php';
require_once 'auth.php';

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST'){
    $email = $_POST['email'] ?? '';
    $paswrd = $_POST['paswrd'] ?? '';

    $message = login_user($email, $paswrd);
    if($message === "Connexion réussie."){
        header("Location: admindashboard.php");
}
}
?>

<!DOCTYPE html>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    
<body>
<div class="container">

    <p><?= htmlspecialchars($message) ?></p>
    <form action="" method="POST">
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" aria-describedby="Votre adresse mail">
        <div id="Besoin d'aide" class="form-text">Nous ne partagerons jamais votre adresse mail avec qui que ce soit.</div>
    </div>
        <div class="mb-3">
            <label for="password" class="form-label">Mot de passe</label>
            <input type="password" class="form-control" id="paswrd" name="paswrd">
    </div>
        <button type="submit" class="btn btn-primary">Se connecter</button>
    </form>
    
</div>
</div>
</body>
</html>