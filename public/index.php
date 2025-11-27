<?php

require_once '../vendor/autoload.php';

use App\Managers\SessionManager;
use App\Models\User;


$session = new SessionManager();

$userId = $session->getUserId();
$user = User::findById($userId);

if (!$session->isLoggedIn()) {
    header('Location: connexion.php');
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1>Hello</h1>
    <?= "Bienvenue " . $user->getEmail(); ?><br>
    <a href="connexion.php">Connexion</a><br>
    <a href="inscription.php">Inscription</a><br>
    <a href="deconnexion.php">Déconnexion</a><br>
</body>

</html>