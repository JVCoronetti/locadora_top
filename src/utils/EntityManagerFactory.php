<?php
namespace App\Utils;

use Doctrine\ORM\EntityManager;
use Doctrine\ORM\ORMSetup;

class EntityManagerFactory {

    public static function create(){
        $config = ORMSetup::createAttributeMetadataConfiguration(
            [__DIR__ . "/../model"],
            true
        );

        $conn = [
            'driver' => 'pdo_mysql',
            'host' => '127.0.0.1',
            'port' => 3307,
            'dbname' => 'locadora',
            'user' => 'locadora_user',
            'password' => '123456'
        ];

        return EntityManager::create($conn, $config);
    }
}