<?php 
include 'includes/config.php';
include 'includes/header.php';

$pedido_id = $_GET['id'] ?? 0;

// Buscar dados do pedido
$stmt = $pdo->prepare("SELECT * FROM pedidos WHERE id = ?");
$stmt->execute([$pedido_id]);
$pedido = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$pedido) {
    echo "<div class='container mt-4'><div class='alert alert-danger'>Pedido não encontrado!</div></div>";
    include 'includes/footer.php';
    exit;
}

// Buscar itens do pedido
$stmt = $pdo->prepare("
    SELECT pi.*, p.nome 
    FROM pedido_itens pi 
    JOIN produtos p ON pi.produto_id = p.id 
    WHERE pi.pedido_id = ?
");
$stmt->execute([$pedido_id]);
$itens = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DegustaWeb</title>
</head>
<body>
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-success">
                <div class="card-header bg-success text-white text-center">
                    <i class="bi bi-check-circle-fill" style="font-size: 3rem;"></i>
                    <h2 class="mt-3">Pedido Confirmado!</h2>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        <h3 class="text-success">Obrigado pelo seu pedido!</h3>
                        <p class="lead">Seu pedido foi recebido com sucesso.</p>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <h5><i class="bi bi-person"></i> Dados do Pedido</h5>
                            <p><strong>Número do Pedido:</strong> #<?= $pedido['id'] ?></p>
                            <p><strong>Aluno:</strong> <?= htmlspecialchars($pedido['nome_aluno']) ?></p>
                            <p><strong>Turma:</strong> <?= htmlspecialchars($pedido['turma']) ?></p>
                            <p><strong>Horário de Retirada:</strong> 
                                <?= date('H:i', strtotime($pedido['horario_retirada'])) ?>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <h5><i class="bi bi-clock"></i> Informações</h5>
                            <p><strong>Data:</strong> <?= date('d/m/Y H:i', strtotime($pedido['data_pedido'])) ?></p>
                            <p><strong>Status:</strong> <span class="badge bg-warning"><?= $pedido['status'] ?></span></p>
                        </div>
                    </div>

                    <hr>

                    <h5><i class="bi bi-list-check"></i> Itens do Pedido</h5>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Item</th>
                                    <th>Quantidade</th>
                                    <th>Preço Unit.</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($itens as $item): ?>
                                <tr>
                                    <td><?= htmlspecialchars($item['nome']) ?></td>
                                    <td><?= $item['quantidade'] ?></td>
                                    <td> <?= number_format($item['preco_unitario'], 2, ',', '.') ?> Kz</td>
                                    <td> <?= number_format($item['preco_unitario'] * $item['quantidade']) ?>Kz</td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr class="table-success">
                                    <td colspan="3" class="text-end"><strong>Total:</strong></td>
                                    <td><strong> <?= number_format($pedido['total']) ?>Kz</strong></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="alert alert-info mt-4">
                        <h6><i class="bi bi-info-circle"></i> Instruções:</h6>
                        <ul class="mb-0">
                            <li>Apresente-se na lanchonete no horário selecionado</li>
                            <li>Informe o número do pedido (#<?= $pedido['id'] ?>)</li>
                            <li>O pagamento é realizado no momento da retirada</li>
                        </ul>
                    </div>

                    <div class="text-center mt-4">
                        <a href="cardapio.php" class="btn btn-primary" onclick="localStorage.removeItem('carrinho');" id="house-effect">
                            Fazer Novo Pedido
                        </a>
                        <a href="index.php" class="btn btn-outline-secondary" onclick="localStorage.removeItem('carrinho');">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-house" viewBox="0 0 16 16">
  <path d="M8.707 1.5a1 1 0 0 0-1.414 0L.646 8.146a.5.5 0 0 0 .708.708L2 8.207V13.5A1.5 1.5 0 0 0 3.5 15h9a1.5 1.5 0 0 0 1.5-1.5V8.207l.646.647a.5.5 0 0 0 .708-.708L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293zM13 7.207V13.5a.5.5 0 0 1-.5.5h-9a.5.5 0 0 1-.5-.5V7.207l5-5z"/>
</svg> Página Inicial
                        </a>
                        
                        <a class="btn btn-outline-secondary" onclick="window.print()">
                            <i class="bi bi-printer"></i> Imprimir
                                </a>
                    
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>



<?php include 'includes/footer.php'; ?>