<?php
include("../src/actions.php");
include("../src/config.php");
include("../src/db.php");
include("../src/helpers.php");
include("../src/routers.php");

$routes = include("../src/routes.php");

repartir($_SERVER['REQUEST_METHOD'], chemin_courant(), $routes);