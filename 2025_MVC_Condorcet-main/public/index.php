<?php
//error_log("page debut");
session_start();
include_once "../vendor/autoload.php";

use Slim\Factory\AppFactory; 
use Slim\Http\Request;

$app = AppFactory::create();
$imcControleur = new \App\Controleur\Controleur_Imc();
$autoControleur = new \App\Controleur\Controleur_Auto();
$cineControleur = new \App\Controleur\Controleur_Cine();

$app->get('/cine', [$cineControleur, 'cineAccueil']);
$app->post('/cine/cinereponse', [$cineControleur, 'cineReponse']);
$app->get('/cine', [$cineControleur, 'cineAccueil']);
$app->post('/cine/reponse', [$cineControleur, 'cineReponse']);
$app->run();