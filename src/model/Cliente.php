<?php
namespace App\Model;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class Cliente {

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private $id;

    #[ORM\Column]
    private $nome;

    #[ORM\Column]
    private $cpf;

    #[ORM\Column]
    private $telefone;

    public function getId(){ return $this->id; }

    public function getNome(){ return $this->nome; }
    public function setNome($nome){ $this->nome = $nome; }

    public function getCpf(){ return $this->cpf; }
    public function setCpf($cpf){ $this->cpf = $cpf; }

    public function getTelefone(){ return $this->telefone; }
    public function setTelefone($telefone){ $this->telefone = $telefone; }
}