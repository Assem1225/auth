<?php

require 'app.php';
require_once 'auth.php';

$message = "";

 if ($_SERVER['REQUEST_METHOD'] === 'POST'){
        $email = $_POST['email'];
        $paswrd = $_POST['paswrd'];
        $nom = $_POST['nom'];

        $message = user_register($email, $paswrd, $nom);
        if($message === "Félicitation, votre compte a été crée."){
            header("Location: login.php");
        }
}
?>

<!DOCTYPE html>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
   
</head>
<body>
<div class="container">

    <p><?= htmlspecialchars($message) ?></p>
      <form action="" method="POST">
        <div class="mb-3">
            <label for="nom" class  ="form-label">Nom</label>
            <input type="text" class="form-control" id="nom" name="nom" aria-describedby="Votre nom">
        </div> 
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


