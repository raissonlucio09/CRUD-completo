<?php

    namespace model;
    use \PDO;

    class Conexao {

        public static function obterConexao() {
            return new PDO('mysql:host=localhost; dbname=produtodb' , 'root', 'uninove');
        }

    }

?>
