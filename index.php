<?php
declare(strict_types=1);
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once 'flight/Flight.php';

require_once 'flight/Flight.php';
// require 'flight/autoload.php';

Flight::route('/', function() {
    Flight::render('accueil');
});


Flight::start();
