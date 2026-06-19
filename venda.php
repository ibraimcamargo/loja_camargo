<?php

namespace DAL;

include_once $_SERVER['DOCUMENT_ROOT'] . "/loja_camargo1/DAL/conexao.php";
include_once $_SERVER['DOCUMENT_ROOT'] . "/loja_camargo1/MODEL/venda.php";

class Venda {

    public function Select() {

        $sql = "SELECT * FROM vendas";

        $con = Conexao::conectar();

        $registros = $con->query($sql);

        Conexao::desconectar();

        $lstVenda = array();

        foreach ($registros as $linha) {

            $venda = new \MODEL\Venda();

            $venda->setId($linha['id']);
            $venda->setIdCliente($linha['id_cliente']);
            $venda->setIdProduto($linha['id_produto']);
            $venda->setQuantidade($linha['quantidade']);
            $venda->setDataVenda($linha['data_venda']);

            $lstVenda[] = $venda;
        }

        return $lstVenda;
    }

    public function SelectById(int $id) {

        $sql = "SELECT * FROM vendas WHERE id = ?";

        $con = Conexao::conectar();

        $query = $con->prepare($sql);

        $query->execute(array($id));

        $linha = $query->fetch(\PDO::FETCH_ASSOC);

        Conexao::desconectar();

        $venda = new \MODEL\Venda();

        $venda->setId($linha['id']);
        $venda->setIdCliente($linha['id_cliente']);
        $venda->setIdProduto($linha['id_produto']);
        $venda->setQuantidade($linha['quantidade']);
        $venda->setDataVenda($linha['data_venda']);

        return $venda;
    }

    public function Insert(\MODEL\Venda $venda) {

        $sql = "INSERT INTO vendas
                (id_cliente, id_produto, quantidade)
                VALUES (?, ?, ?)";

        $con = Conexao::conectar();

        $query = $con->prepare($sql);

        $result = $query->execute(array(
            $venda->getIdCliente(),
            $venda->getIdProduto(),
            $venda->getQuantidade()
        ));

        Conexao::desconectar();

        return $result;
    }

  public function Update(\MODEL\Venda $venda) {

    $sql = "UPDATE vendas
            SET id_cliente = ?,
                id_produto = ?,
                quantidade = ?
            WHERE id = ?";

    $con = Conexao::conectar();

    $query = $con->prepare($sql);

    $result = $query->execute(array(
        $venda->getIdCliente(),
        $venda->getIdProduto(),
        $venda->getQuantidade(),
        $venda->getId()
    ));

    Conexao::desconectar();

    return $result;
}

public function Delete(int $id) {

    $sql = "DELETE FROM vendas WHERE id = ?";

    $con = Conexao::conectar();

    $query = $con->prepare($sql);

    $result = $query->execute(array($id));

    Conexao::desconectar();

    return $result;
}  
}