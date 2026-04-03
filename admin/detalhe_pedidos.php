<?php
include '../includes/config.php';

// Verificação básica de acesso

$pedido_id = $_GET['id'] ?? 0;

// Buscar dados do pedido
$stmt = $pdo->prepare("SELECT * FROM pedidos WHERE id = ?");
$stmt->execute([$pedido_id]);
$pedido = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$pedido) {
    die("Pedido não encontrado!");
}

// Buscar itens do pedido
$stmt = $pdo->prepare("
    SELECT pi.*, p.nome, p.descricao 
    FROM pedido_itens pi 
    JOIN produtos p ON pi.produto_id = p.id 
    WHERE pi.pedido_id = ?
");
$stmt->execute([$pedido_id]);
$itens = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalhes do Pedido #<?= $pedido_id ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <?php include '../includes/sidebar.php' ?>
</head>
<body>
    
<div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 bg-dark text-white p-3 min-vh-100">
                <div class="p-3">
                    <h5><i class="bi bi-shield-check"></i> DegustaWeb Admin</h5>
                    <hr class="bg-light">
                </div>
                <nav class="nav flex-column">
                    <a class="nav-link item rounded" href="admin.php">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                    <a class="nav-link item rounded" href="admin_pedidos.php">
                        <i class="bi bi-list-check"></i> Pedidos
                    </a>
                    <a class="nav-link active item rounded" href="admin_produtos.php">
                        <i class="bi bi-cup-straw"></i> Produtos
                    </a>
                    <a class="nav-link item rounded" href="../index.php" target="_blank">
                        <i class="bi bi-eye"></i> Ver Site
                    </a>
                    <a class="nav-link text-danger item rounded" href="admin.php?logout=1">
                        <i class="bi bi-box-arrow-right"></i> Sair
                    </a>
                </nav>
            </div>


            <!-- Conteúdo Principal -->
            <div class="col-md-9 col-lg-10 p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2><i class="bi bi-receipt"></i> Detalhes do Pedido #<?= $pedido_id ?></h2>
                    <a href="admin_pedidos.php" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Voltar
                    </a>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="card mb-4">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0"><i class="bi bi-person"></i> Dados do Aluno</h5>
                            </div>
                            <div class="card-body">
                                <p><strong>Nome:</strong> <?= htmlspecialchars($pedido['nome_aluno']) ?></p>
                                <p><strong>Turma:</strong> <?= htmlspecialchars($pedido['turma']) ?></p>
                                <p><strong>Horário de Retirada:</strong> <?= date('H:i', strtotime($pedido['horario_retirada'])) ?></p>
                                <p><strong>Data do Pedido:</strong> <?= date('d/m/Y H:i', strtotime($pedido['data_pedido'])) ?></p>
                                <p>
                                    <strong>Status:</strong> 
                                    <span class="badge bg-<?= $pedido['status'] === 'pendente' ? 'warning' : 'success' ?>">
                                        <?= $pedido['status'] === 'pendente' ? 'Pendente' : 'Finalizado' ?>
                                    </span>
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card mb-4">
                            <div class="card-header bg-success text-white">
                                <h5 class="mb-0"><i class="bi bi-currency-dollar"></i> Resumo Financeiro</h5>
                            </div>
                            <div class="card-body">
                                <p><strong>Total do Pedido: </strong><?= ($pedido['total']) ?> Kz</p>
                                
                                <?php if ($pedido['status'] === 'pendente'): ?>
                                    <hr>
                                    <a href="admin_pedidos.php?finalizar=<?= $pedido_id ?>" 
                                       class="btn btn-success w-100"
                                       onclick="return confirm('Marcar pedido #<?= $pedido_id ?> como finalizado?')">
                                        <i class="bi bi-check-circle"></i> Marcar como Finalizado
                                    </a>
                                <?php else: ?>
                                    <div class="alert alert-success">
                                        <i class="bi bi-check-circle"></i> Pedido finalizado
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0"><i class="bi bi-list-check"></i> Itens do Pedido</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Produto</th>
                                        <th>Descrição</th>
                                        <th>Quantidade</th>
                                        <th>Preço Unit.</th>
                                        <th>Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($itens as $item): ?>
                                    <tr>
                                        <td><strong><?= htmlspecialchars($item['nome']) ?></strong></td>
                                        <td><?= htmlspecialchars($item['descricao']) ?></td>
                                        <td><?= $item['quantidade'] ?></td>
                                        <td> <?= ($item['preco_unitario']) ?>Kz</td>
                                        <td><strong> <?=($item['preco_unitario'] * $item['quantidade']) ?> Kz</strong></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                                <tfoot class="table-success">
                                    <tr>
                                        <td colspan="4" class="text-end"><strong>Total do Pedido:</strong></td>
                                        <td><strong> <?= ($pedido['total']) ?> Kz</strong></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>