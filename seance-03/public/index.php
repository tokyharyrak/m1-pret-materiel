<?php
require __DIR__ . '/../src/config.php';
require __DIR__ . '/../src/db.php';
require __DIR__ . '/../src/helpers.php';
require __DIR__ . '/../src/actions.php';
require __DIR__ . '/../src/router.php';
session_start();
$routes = require __DIR__ . '/../src/routes.php';
repartir($_SERVER['REQUEST_METHOD'], chemin_courant(), $routes);