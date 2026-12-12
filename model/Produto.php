<?php

    namespace model;
    use \PDO;
    
    require_once 'Conexao.php';

    class Produto {
        private $codigo;
        private $produto;
        private $precoUnitario;

        public function __construct($codigo, $produto, $precoUnitario) {
            $this->codigo = $codigo;
            $this->produto = $produto;
            $this->precoUnitario = $precoUnitario;
        }

        public function getCodigo() {
            return $this->codigo;
        }

        public function getProduto() {
            return $this->produto;
        }

        public function getPrecoUnitario() {
            return $this->precoUnitario;
        }

        public function buscarTodosProdutos() {
            // Conexão com Banco de Dados
            $pdo = Conexao::obterConexao();
            $statement = $pdo->query('select * from Produto');

            return $statement->fetchAll(PDO::FETCH_ASSOC);
        }

        public function cadastrar() {
            $pdo = Conexao::obterConexao();

            // Prepara a instrução SQL
            $stmt = $pdo->prepare("insert into Produto(produto, preco_unitario) values (:produto, :preco_unitario)");
            $stmt->bindParam(':produto', $this->produto);
            $stmt->bindParam(':preco_unitario', $this->precoUnitario);

            $stmt->execute();
        }

        public function excluir() {
            $pdo = Conexao::obterConexao();
            
            $stmt = $pdo->prepare("delete from Produto where codigo = :codigo");
            $stmt->bindParam(':codigo', $this->codigo);
            
            $stmt->execute();
        }
    
        public function buscarProdutoPorCodigo($codigo) {
            $pdo = Conexao::obterConexao();
            
            $stmt = $pdo->prepare("select * from Produto where codigo = :codigo");
            $stmt->bindParam(':codigo', $codigo);
            $stmt->execute();
            
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }
        
        public function alterar() {
            $pdo = Conexao::obterConexao();

            $stmt = $pdo->prepare("update Produto set produto = :produto, preco_unitario = :preco_unitario where codigo = :codigo");
            $stmt->bindParam(':codigo', $this->codigo);
            $stmt->bindParam(':produto', $this->produto);
            $stmt->bindParam(':preco_unitario', $this->precoUnitario);

            $stmt->execute();
        }
    }

?>
