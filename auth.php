<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

require 'db.php';
session_start();

function user_register($email, $paswrd, $nom){
   

    global $pdo;
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)){
        return "L'email ou le mot de passe est invalide.";
    }
    if (strlen($paswrd)< 8){
        return "Le mot de passe est trop court.";
    }

    $hashed = password_hash($paswrd, PASSWORD_DEFAULT);

    $signup = $pdo->prepare("INSERT INTO users(nom, email, paswrd)VALUES(:n, :e, :p)"); 
    $signup -> execute(['n' => $nom, 'e' => $email, 'p' => $hashed]);

    return "Félicitation, votre compte a été crée."; 
    
}


function login_user($email, $paswrd){
    global $pdo;

    $login = $pdo -> prepare("SELECT * FROM users WHERE email = :e");
    $login -> execute(['e' => $email]);
    $user = $login -> fetch();

    if (!$user){
        return "Utilisateur introuvable.";
    }

    if (password_verify($paswrd, $user['paswrd'])){
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['nom'] = $user['nom'];    

        return "Connexion réussie."; 

    }   else{
        
        return "Mot de passe incorrect.";
    }
}





