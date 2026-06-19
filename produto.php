<?php

namespace DAL;

include_once $_SERVER['DOCUMENT_ROOT'] . "/loja_camargo1/DAL/conexao.php";
include_once $_SERVER['DOCUMENT_ROOT'] . "/loja_camargo1/MODEL/produto.php";

class Produto {

    public function Select() {

        $sql = "SELECT * FROM produtos";

        $con = Conexao::conectar();

        $registros = $con->query($sql);

        Conexao::desconectar();

        $lstProduto = array();

        foreach ($registros as $linha) {

            $produto = new \MODEL\Produto();

            $produto->setId($linha['id']);
            $produto->setNome($linha['nome']);
            $produto->setDescricao($linha['descricao']);
            $produto->setPreco($linha['preco']);
            $produto->setEstoque($linha['estoque']);
            $produto->setIdFornecedor($linha['id_fornecedor']);

            $lstProduto[] = $produto;
        }

        return $lstProduto;
    }

    public function SelectById(int $id) {

        $sql = "SELECT * FROM produtos WHERE id = ?";

        $con = Conexao::conectar();

        $query = $con->prepare($sql);

        $query->execute(array($id));

        $linha = $query->fetch(\PDO::FETCH_ASSOC);

        Conexao::desconectar();

        $produto = new \MODEL\Produto();

        $produto->setId($linha['id']);
        $produto->setNome($linha['nome']);
        $produto->setDescricao($linha['descricao']);
        $produto->setPreco($linha['preco']);
        $produto->setEstoque($linha['estoque']);
        $produto->setIdFornecedor($linha['id_fornecedor']);

        return $produto;
    }

    public function Insert(\MODEL\Produto $produto) {

        $sql = "INSERT INTO produtos
                (nome, descricao, preco, estoque, id_fornecedor)
                VALUES (?, ?, ?, ?, ?)";

        $con = Conexao::conectar();

        $query = $con->prepare($sql);

        $result = $query->execute(array(
            $produto->getNome(),
            $produto->getDescricao(),
            $produto->getPreco(),
            $produto->getEstoque(),
            $produto->getIdFornecedor()
        ));

        Conexao::desconectar();

        return $result;
    }

    public function Update(\MODEL\Produto $produto) {

        $sql = "UPDATE produtos
                SET nome = ?,
                    descricao = ?,
                    preco = ?,
                    estoque = ?,
                    id_fornecedor = ?
                WHERE id = ?";

        $con = Conexao::conectar();

        $query = $con->prepare($sql);

        $result = $query->execute(array(
            $produto->getNome(),
            $produto->getDescricao(),
            $produto->getPreco(),
            $produto->getEstoque(),
            $produto->getIdFornecedor(),
            $produto->getId()
        ));

        Conexao::desconectar();

        return $result;
    }

    public function Delete(int $id) {

        $sql = "DELETE FROM produtos WHERE id = ?";

        $con = Conexao::conectar();

        $query = $con->prepare($sql);

        $result = $query->execute(array($id));

        Conexao::desconectar();

        return $result;
    }
}