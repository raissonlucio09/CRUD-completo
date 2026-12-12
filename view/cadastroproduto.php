<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Produto</title>
</head>
<body>
    <div class="cabecalho">
        <!-- <h1>Cadastro de Produtos</h1> -->
        <?php echo isset($produtoData['codigo']) ? "<h1>Alterar Produto</h1>" : "<h1>Cadastro de Produtos</h1>" ?>
    </div>

    <div class="formulario">
        <form action="index.php" method="POST">
            <h2>Cadastrar Produto</h2>
            <label>Código: </label><input type="text" name="txtcodigo" value="<?php echo isset($produtoData['codigo']) ? $produtoData['codigo'] : ""; ?>" readonly>
            <label>Produto: </label><input type="text" name="txtproduto" value="<?php echo isset($produtoData['produto']) ? $produtoData['produto'] : ""; ?>">
            <label>Preço Unitário: </label><input type="text" name="txtprecounitario" value="<?php echo isset($produtoData['preco_unitario']) ? $produtoData['preco_unitario'] : ""; ?>">
            <input type="hidden" name="acao" value="<?php echo isset($produtoData['codigo']) ? 'alterar' : 'cadastrar' ?>">
            <input class="button" type="submit" value="<?php echo isset($produtoData['codigo']) ? 'Salvar' : 'Cadastrar' ?>">
        </form>
    </div>

    <style>
        * {
            margin: 0;
            padding: 0;
        }
        .cabecalho {
            background-color: #ffffff;
            width: 100dvw;
            height: 130px;
            box-shadow: 0 4px 12px rgb(0 0 0 / 15%);
        }
        .cabecalho h1 {
            padding-top: 25px;
            text-align: center;
        }        
        .formulario {
            display: flex;
            justify-content: center;
        }
        form {
            margin-top: 20px;
            padding: 12px;
            display: flex;
            flex-direction: column;
        }

        form label {
            margin-top: 10px;
        }

        form .button {
            margin-top: 10px;
            background-color: #ffffff;
            border: 1px solid #000000;
            height: 25px;
            border-radius: 2px;
            box-shadow: 0 0px 12px 3px rgb(2 54 75 / 52%);
        }

        
    </style>
</body>
</html>
