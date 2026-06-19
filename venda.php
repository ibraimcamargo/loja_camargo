<?php

namespace MODEL;

class Venda {

    private $id;
    private $id_cliente;
    private $id_produto;
    private $quantidade;
    private $data_venda;

    public function getId() {
        return $this->id;
    }

    public function setId($id) {
        $this->id = $id;
    }

    public function getIdCliente() {
        return $this->id_cliente;
    }

    public function setIdCliente($id_cliente) {
        $this->id_cliente = $id_cliente;
    }

    public function getIdProduto() {
        return $this->id_produto;
    }

    public function setIdProduto($id_produto) {
        $this->id_produto = $id_produto;
    }

    public function getQuantidade() {
        return $this->quantidade;
    }

    public function setQuantidade($quantidade) {
        $this->quantidade = $quantidade;
    }

    public function getDataVenda() {
        return $this->data_venda;
    }

    public function setDataVenda($data_venda) {
        $this->data_venda = $data_venda;
    }
}