<?php
use PHPUnit\Framework\TestCase;
use App\Model\Cliente;

class ClienteTest extends TestCase {

    public function testNome(){
        $c = new Cliente();
        $c->setNome("João");
        $this->assertEquals("João", $c->getNome());
    }
}