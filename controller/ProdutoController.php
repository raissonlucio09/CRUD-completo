<?php

require_once "model/Produto.php";

use \model\Produto;

class ProdutoController {
    public function listarProdutos() {
        $produto = new Produto(null, null, null);
        $produtos = $produto->buscarTodosProdutos();
        
        include "view/listadeprodutos.php";
    }

    public function cadastrar() {
        $codigo = null;
        $produto = $_POST['txtproduto'];
        $precoUnitario = $_POST['txtprecounitario'];

        // Criar um novo produto
        $produtoModel = new Produto($codigo, $produto, $precoUnitario);
        $produtoModel->cadastrar();

        header("Location: index.php");
        exit();
    }

    public function excluir() {
        if(isset($_GET['codigo'])) {
            $codigo = $_GET['codigo'];

            $produto = new Produto($codigo, null, null);
            $produto->excluir();

            header("Location: index.php");
            exit();
        }
    }

    public function mostrarPaginaCadastro() {
        include __DIR__ . "/../view/cadastroproduto.php";
    }

    public function mostrarPaginaAlterar() {
        if(isset($_GET['codigo'])) {
            $codigo = $_GET['codigo'];

            $produtoModel = new Produto(null, null, null);
            $produtoData = $produtoModel->buscarProdutoPorCodigo($codigo);

            include __DIR__ . "/../view/cadastroproduto.php";
        }
    }

    public function alterar() {

        $codigo = $_POST['txtcodigo'];
        $produto = $_POST['txtproduto'];
        $precoUnitario = $_POST['txtprecounitario'];

        // Altera o produto
        $produtoModel = new Produto($codigo, $produto, $precoUnitario);
        $produtoModel->alterar();

        header("Location: index.php");
        exit();
    }

}

?>
