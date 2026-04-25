<?php
namespace App\DAO;

use App\Model\Cliente;
use Doctrine\ORM\EntityManager;

class ClienteDAO extends GenericDAO {

    public function __construct(EntityManager $em){
        parent::__construct($em, Cliente::class);
    }
}