<?php
namespace App\Controller;

use App\Model\Cliente;
use App\DAO\ClienteDAO;

class ClienteController {

    private $dao;

    public function __construct($dao){
        $this->dao = $dao;
    }

    public function salvar($dados){
        $c = new Cliente();
        $c->setNome($dados['nome']);
        $c->setCpf($dados['cpf']);
        $c->setTelefone($dados['telefone']);
        $this->dao->salvar($c);
    }

    public function listar(){
        return $this->dao->listar();
    }
}