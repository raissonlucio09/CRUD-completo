<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <h1>Lista de Produtos</h1>

    <a href='index.php?acao=paginacadastrar'><button>Cadastrar Produto</button></a><br><br>

    <table border="1" style="width: 35%;">
        <thead>
            <tr style="background-color: black; color: white;">
                <th>Código</th>
                <th>Produto</th>
                <th>Preço Unitário</th>
                <th colspan="2">Ação</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($produtos as $produto): ?>
            <tr>
                <td><?php echo $produto['codigo']; ?></td>
                <td><?php echo $produto['produto']; ?></td>
                <td><?php echo "R$ " . number_format($produto['preco_unitario'], 2, ',', '.'); ?></td>
                <td><a href='index.php?acao=paginaalterar&codigo=<?php echo $produto['codigo'] ?>'>ALTERAR</a></td>
                <td><a href='index.php?acao=excluir&codigo=<?php echo $produto['codigo'] ?>'>EXCLUIR</a></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <style>

    </style>
</body>
</html>
