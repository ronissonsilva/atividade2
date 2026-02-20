<?php

$route = $_GET['route'] ?? 'home';

switch ($route) {

    case 'home':
     break;

    case 'users':
        users_controller();
        break;


    case 'products':

        products_controller();
        break;


    case 'about':

        about_controller();
        break;
    case 'contact':
        contact_controller();
        break;

    default:
        echo "<h1>404 - Página não encontrada</h1>";
        echo menu();
        break;
}

?>
