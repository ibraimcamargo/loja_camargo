<?php

namespace DAL;

include_once $_SERVER['DOCUMENT_ROOT'] . "/loja_camargo1/DAL/conexao.php";
include_once $_SERVER['DOCUMENT_ROOT'] . "/loja_camargo1/MODEL/cliente.php";

class Cliente {

    public function Select() {

        $sql = "SELECT * FROM clientes";

        $con = Conexao::conectar();

        $registros = $con->query($sql);

        Conexao::desconectar();

        $lstCliente = array();

        foreach ($registros as $linha) {

            $cliente = new \MODEL\Cliente();

            $cliente->setId($linha['id']);
            $cliente->setNome($linha['nome']);
            $cliente->setCpf($linha['cpf']);
            $cliente->setTelefone($linha['telefone']);
            $cliente->setEmail($linha['email']);

            $lstCliente[] = $cliente;
        }

        return $lstCliente;
    }

    public function SelectById(int $id) {

        $sql = "SELECT * FROM clientes WHERE id = ?";

        $con = Conexao::conectar();

        $query = $con->prepare($sql);

        $query->execute(array($id));

        $linha = $query->fetch(\PDO::FETCH_ASSOC);

        Conexao::desconectar();

        $cliente = new \MODEL\Cliente();

        $cliente->setId($linha['id']);
        $cliente->setNome($linha['nome']);
        $cliente->setCpf($linha['cpf']);
        $cliente->setTelefone($linha['telefone']);
        $cliente->setEmail($linha['email']);

        return $cliente;
    }

    public function Insert(\MODEL\Cliente $cliente) {

        $sql = "INSERT INTO clientes
                (nome, cpf, telefone, email)
                VALUES (?, ?, ?, ?)";

        $con = Conexao::conectar();

        $query = $con->prepare($sql);

        $result = $query->execute(array(
            $cliente->getNome(),
            $cliente->getCpf(),
            $cliente->getTelefone(),
            $cliente->getEmail()
        ));

        Conexao::desconectar();

        return $result;
    }

    public function Update(\MODEL\Cliente $cliente) {

        $sql = "UPDATE clientes
                SET nome = ?, cpf = ?, telefone = ?, email = ?
                WHERE id = ?";

        $con = Conexao::conectar();

        $query = $con->prepare($sql);

        $result = $query->execute(array(
            $cliente->getNome(),
            $cliente->getCpf(),
            $cliente->getTelefone(),
            $cliente->getEmail(),
            $cliente->getId()
        ));

        Conexao::desconectar();

        return $result;
    }

    public function Delete(int $id) {

        $sql = "DELETE FROM clientes WHERE id = ?";

        $con = Conexao::conectar();

        $query = $con->prepare($sql);

        $result = $query->execute(array($id));

        Conexao::desconectar();

        return $result;
    }
}