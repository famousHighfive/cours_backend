<?php

use Controllers\Auth\AuthController;
use Controllers\CoursController;
use Controllers\EtudiantController;
use Controllers\PageController;
use Controllers\UserController;

// on recupère la route demandée par l'utilisateur
$route = $_SERVER['REQUEST_URI'];

// on traite la route pour enlever les paramètres de requête
$route = explode('?', $route)[0];

// supprimer les slashes de début
if(strlen($route) > 1 ) {
    $route = substr($route, 1);
}

// Diviser la chaine par le tiret
$part = explode('-', $route);

//Determiner le controller et l'action
$controllerName = $part[0] ?? '/';
$action = $part[1] ?? 'home';
$id = $_GET['id'] ?? null;

// var_dump($route);

// Determiner le controller a appelé
if(isset($controllerName)){
    try {
        switch($controllerName){

        case '/':
            $controllerInstance = new PageController();
            break;

        case 'page':
            $controllerInstance = new PageController();
            break;

        case 'cours':
            $controllerInstance = new CoursController();
            break;

        case 'etudiant':
            $controllerInstance = new EtudiantController();
            break;
        case 'auth':
            $controllerInstance = new AuthController();
            break;
        case 'user':
            $controllerInstance = new UserController();
            break;


        default:
        echo "Controller non existant !";
        break;
    }
    } catch (Exception $e) {
        echo "erreur..." . $e->getMessage();
    }
}

// Determiner l'action a appelé
if(isset($action)){
    try {
        switch($action){
        case 'home':
            $controllerInstance->homePage();
            break;
        case 'cours':
            $controllerInstance->coursPage();
            break;
        case 'etudiant':
            $controllerInstance->etudiantPage();
            break;
        case 'contact':
            $controllerInstance->contactPage();
            break;
            case 'user':
                $controllerInstance->userPage();
                break;
        case 'profile':
            $controllerInstance->profilPage();
            break;
        case 'register':
            $controllerInstance->registerPage();
            break;
        case 'login':
            $controllerInstance->loginPage();
            break;
        case 'create':
            $controllerInstance->store($_POST);
            break;
        case 'delete':
            $controllerInstance->destroy($id);
            break;
        case 'edit':
            $controllerInstance->edit($id);
            break;
        case 'update':
            $controllerInstance->update($_POST);
            break;
        case 'updaterole':
            $controllerInstance->updateRole();
            break;
        case 'remove':
            $controllerInstance->supprimer($id);
            break;
        case 'signin':
            $controllerInstance->login($_POST);
            break;
        case 'signup':
            $controllerInstance->register($_POST);
            break;
        case 'logout':
            $controllerInstance->logout();
            break;

        default:
        echo "Actions non existant !";
        break;
    }
    } catch (Exception $e) {
        echo "erreur..." . $e->getMessage();
    }
}

?>