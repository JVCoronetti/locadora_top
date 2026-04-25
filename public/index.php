<?php
require_once __DIR__ . '/../vendor/autoload.php';

use App\Utils\EntityManagerFactory;
use App\DAO\ClienteDAO;
use App\Controller\ClienteController;

$em = EntityManagerFactory::create();
$dao = new ClienteDAO($em);
$controller = new ClienteController($dao);

$clientes = $controller->listar();

foreach($clientes as $c){
    echo $c->getNome()."<br>";
}