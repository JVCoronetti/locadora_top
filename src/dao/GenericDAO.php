<?php
namespace App\DAO;

use Doctrine\ORM\EntityManager;

class GenericDAO {

    protected $em;
    protected $class;

    public function __construct(EntityManager $em, $class){
        $this->em = $em;
        $this->class = $class;
    }

    public function salvar($obj){
        $this->em->persist($obj);
        $this->em->flush();
    }

    public function listar(){
        return $this->em->getRepository($this->class)->findAll();
    }
}