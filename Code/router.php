<?php

$route = [
    'GET' => [
        '/' => ['controller' => 'controller', 'action' => 'afficherVentes'],
        '/dettes' => ['controller' => 'controller', 'action' => 'afficherDettes']
    ],
    'POST' => [
        '/vente' => ['controller' => 'controller', 'action' => 'enregistrerVente'],
        '/paiement' => ['controller' => 'controller', 'action' => 'enregistrerPaiement']
    ]
];

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

if (isset($route[$method][$uri])) {
    $controller = $route[$method][$uri]['controller'];
    $action = $route[$method][$uri]['action'];
    $file = __DIR__ . "/$controller.php";

    if (file_exists($file)) {
        require_once $file;
        if (function_exists($action)) {
            $action();
        } else {
            echo "Action introuvable";
        }
    } else {
        echo "Contrôleur introuvable";
    }
} else {
    echo "Page introuvable";
}
