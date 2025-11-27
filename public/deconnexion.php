<?php

use App\Managers\SessionManager;

require_once '../vendor/autoload.php';

$session = new SessionManager();
$session->logout();
header('Location: index.php');