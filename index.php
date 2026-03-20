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

$link = mysqli_connect('localhost', 'root', 'root', 'geobase', 3306);
mysqli_set_charset($link, "utf8");
// stocker une variable globale
Flight::set('geobase', $link);
// récupérer la variable

Flight::route('/villes', function() {
    $recherche = $_GET['recherche'];
    $link = Flight::get('geobase');
    if (isset($_GET['filtre'])) {
        $filtre = $_GET['filtre'];
    } else {
        $filtre = '0';
    };
    $data = [];
    if ($recherche != '') {

        if ($filtre === '1') {
            $textederequete = $recherche . '%';        
        } elseif ($filtre === '2') {
            $textederequete = '%' . $recherche;        
        } elseif ($filtre === '3') {
            $textederequete = '%' . $recherche . '%';  
        } else {
            $textederequete = $recherche . '%';        
        }

        $textederequete = mysqli_real_escape_string($link, $textederequete);
        $sql = "SELECT nom, insee, ST_X(ST_GeomFromText(ST_AsText(ST_Centroid(geometry)),4326)) AS lon, 
        ST_Y(ST_GeomFromText(ST_AsText(ST_Centroid(geometry)),4326)) AS lat FROM geobase.communes WHERE nom LIKE '$textederequete' LIMIT 10";
        $requete = mysqli_query($link, $sql);
        foreach ($requete as $ville) { 
            $data[]=$ville;
        }
    }
    
    Flight::json($data);
});


Flight::start();
