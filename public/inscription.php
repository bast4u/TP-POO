<?php

require_once '../vendor/autoload.php';

use App\Models\User;
use App\Validators\FormValidator;
use App\Managers\SessionManager;

$session = new SessionManager();
$validator = new FormValidator();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST["email"], $_POST["password"],  $_POST["confirmpassword"])) {

    $email = htmlspecialchars($_POST['email']);
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirmpassword'];

    $validator->validateEmail($email);
    $validator->validateUniqueEmail($email);
    $validator->validatePassword($password);
    $validator->validatePasswordMatch($password, $confirmPassword);

    if (!$validator->hasErrors()) {
        $user = new User();
        $user->setEmail($email);
        $user->setPassword($password);

        // if pour les erreurs inattendues
        if ($user->save()) {
            $session->login($user->getId());
            header('Location: index.php');
            exit;
        } else {
            $errors[] = "Erreur inattendu lors de l'inscription.";
        }
    } else {
        $errors = $validator->getErrors();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire avec POST</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-6 mx-auto">
                <h1>Inscription</h1>
                <form action="" method="POST" class="mb-4">
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input class="form-control" id="email" name="email">
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input class="form-control" id="password" name="password" minlength="8">
                    </div>
                    <div class="mb-3">
                        <label for="confirmpassword" class="form-label">Confirm Password</label>
                        <input class="form-control" id="confirmpassword" name="confirmpassword">
                    </div>
                    <button type="submit" class="btn btn-primary">Envoyer</button>
                </form>
            </div>
        </div>
    </div>

    <?php if (!empty($errors)) : ?>
        <div class="alert alert-danger">
            <?php foreach ($errors as $error) : ?>
                <p><?= $error ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($successMessage)) : ?>
        <div class="alert alert-success">
            <p><?= htmlspecialchars($successMessage) ?></p>
        </div>
    <?php endif; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>