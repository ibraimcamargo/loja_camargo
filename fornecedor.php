<?php

namespace DAL;

include_once $_SERVER['DOCUMENT_ROOT'] . "/loja_camargo1/DAL/conexao.php";
include_once $_SERVER['DOCUMENT_ROOT'] . "/loja_camargo1/MODEL/fornecedor.php";

class Fornecedor {

    public function Select() {

        $sql = "SELECT * FROM fornecedores";

        $con = Conexao::conectar();

        $registros = $con->query($sql);

        Conexao::desconectar();

        $lstFornecedor = array();

        foreach ($registros as $linha) {

            $fornecedor = new \MODEL\Fornecedor();

            $fornecedor->setId($linha['id']);
            $fornecedor->setNome($linha['nome']);
            $fornecedor->setCnpj($linha['cnpj']);
            $fornecedor->setTelefone($linha['telefone']);
            $fornecedor->setEmail($linha['email']);

            $lstFornecedor[] = $fornecedor;
        }

        return $lstFornecedor;
    }

    public function SelectById(int $id) {

        $sql = "SELECT * FROM fornecedores WHERE id = ?";

        $con = Conexao::conectar();

        $query = $con->prepare($sql);

        $query->execute(array($id));

        $linha = $query->fetch(\PDO::FETCH_ASSOC);

        Conexao::desconectar();

        $fornecedor = new \MODEL\Fornecedor();

        $fornecedor->setId($linha['id']);
        $fornecedor->setNome($linha['nome']);
        $fornecedor->setCnpj($linha['cnpj']);
        $fornecedor->setTelefone($linha['telefone']);
        $fornecedor->setEmail($linha['email']);

        return $fornecedor;
    }

    public function Insert(\MODEL\Fornecedor $fornecedor) {

        $sql = "INSERT INTO fornecedores
                (nome, cnpj, telefone, email)
                VALUES (?, ?, ?, ?)";

        $con = Conexao::conectar();

        $query = $con->prepare($sql);

        $result = $query->execute(array(
            $fornecedor->getNome(),
            $fornecedor->getCnpj(),
            $fornecedor->getTelefone(),
            $fornecedor->getEmail()
        ));

        Conexao::desconectar();

        return $result;
    }

    public function Update(\MODEL\Fornecedor $fornecedor) {

        $sql = "UPDATE fornecedores
                SET nome = ?, cnpj = ?, telefone = ?, email = ?
                WHERE id = ?";

        $con = Conexao::conectar();

        $query = $con->prepare($sql);

        $result = $query->execute(array(
            $fornecedor->getNome(),
            $fornecedor->getCnpj(),
            $fornecedor->getTelefone(),
            $fornecedor->getEmail(),
            $fornecedor->getId()
        ));

        Conexao::desconectar();

        return $result;
    }

    public function Delete(int $id) {

        $sql = "DELETE FROM fornecedores WHERE id = ?";

        $con = Conexao::conectar();

        $query = $con->prepare($sql);

        $result = $query->execute(array($id));

        Conexao::desconectar();

        return $result;
    }
}