<?php
require_once '../config/database.php';

// buscar todos os produtos
$sql = "SELECT * FROM produtos";
$stmt = $pdo->query($sql);
$products = $stmt->fetchAll();
?>

<!DOCTYPE HTML>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Produtos</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body>
        <div class="container mt-4">
            <h1>Produtos</h1>
            <a href="criar.php" class="btn btn-primary mb-3">Novo Produto</a>
            <table class="table table-bordered">
                <thread>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Preço</th>
                        <th>Quantidade</th>
                        <th>Ações</th>
                    </tr>
                </thread>
                <tbody>
<?php foreach ($products as $product): ?>
                    <tr>
                        <td><?= $product['id'] ?></td>
                        <td><?= $product['name'] ?></td>
                        <td>R$ <?= number_format($product['price'], 2, ',', '.') ?></td>
                        <td><?= $product['quantity'] ?></td><td>
                            <a href="editar.php?id=<?= $product['id'] ?>" class="btn-warning btn-sm">Editar</a>
                            <a href="excluir.php?id=<?= $product['id'] ?>" class="btn btn-danger btn-sm">Excluir</a>
                        </td>
                    </tr>
<?php endforeach; ?>
                </tbody>
        </div>
    </body>

</html>