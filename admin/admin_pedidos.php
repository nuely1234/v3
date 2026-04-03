<?php
include '../includes/config.php';

// Verificação básica de acesso


// Marcar como finalizado
if (isset($_GET['finalizar'])) {
    $pedido_id = $_GET['finalizar'];
    $stmt = $pdo->prepare("UPDATE pedidos SET status = 'finalizado' WHERE id = ?");
    $stmt->execute([$pedido_id]);
    header('Location: admin_pedidos.php?success=1');
    exit;
}

// Filtrar por status
$status_filter = $_GET['status'] ?? 'todos';
$where = "";
if ($status_filter === 'pendente') {
    $where = "WHERE status = 'pendente'";
} elseif ($status_filter === 'finalizado') {
    $where = "WHERE status = 'finalizado'";
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestão de Pedidos</title>
    <link rel="stylesheet" href="../css/bootstrap.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
<?php include '../includes/sidebar.php' ?>
</head>
<body>
    
<div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 sidebar min-vh-100 p-3 bg-dark">
                <div class="p-3 text-white">
                    <h5><i class="bi bi-shield-check"></i> DegustaWeb admin</h5>
                    <hr class="bg-light">
                </div>
                <nav class="nav flex-column ">
                    
                    <a class="nav-link rounded item" href="admin.php">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                    <a class="nav-link rounded item" href="admin_pedidos.php">
                        <i class="bi bi-list-check"></i> Pedidos
                    </a>
                    <a class="nav-link rounded item" href="gst_produtos.php">
                        <i class="bi bi-cup-straw"></i> Produtos
                    </a>
                    <a class="nav-link rounded item" href="../index.php" target="_blank">
                        <i class="bi bi-eye"></i> Ver Site
                    </a>
                    
                    <a class="nav-link rounded text-danger item" href="admin.php?logout=1">
                        <i class="bi bi-box-arrow-right"></i> Sair
                    </a>
                    
                    
                </nav>
            </div>


            <!-- Conteúdo Principal -->
            <div class="col-md-9 col-lg-10 p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2><i class="bi bi-list-check"></i> Gestão de Pedidos</h2>
                    
                    <!-- Filtros -->
                    <div class="btn-group">
                        <a href="admin_pedidos.php?status=todos" class="btn btn-outline-primary <?= $status_filter === 'todos' ? 'active' : '' ?>">Todos</a>
                        <a href="admin_pedidos.php?status=pendente" class="btn btn-outline-warning <?= $status_filter === 'pendente' ? 'active' : '' ?>">Pendentes</a>
                        <a href="admin_pedidos.php?status=finalizado" class="btn btn-outline-success <?= $status_filter === 'finalizado' ? 'active' : '' ?>">Finalizados</a>
                    </div>
                </div>

                <?php if (isset($_GET['success'])): ?>
                    <div class="alert alert-success">Pedido marcado como finalizado!</div>
                <?php endif; ?>

                <div class="card">
                    <div class="card-body">
                        <?php
                        $stmt = $pdo->query("SELECT * FROM pedidos $where ORDER BY data_pedido DESC");
                        $pedidos = $stmt->fetchAll(PDO::FETCH_ASSOC);
                        
                        if (empty($pedidos)) {
                            echo '<div class="alert alert-info text-center">Nenhum pedido encontrado.</div>';
                        } else {
                            echo '<div class="table-responsive">';
                            echo '<table class="table table-striped table-hover">';
                            echo '<thead class="table-dark">';
                            echo '<tr>';
                            echo '<th>ID</th>';
                            echo '<th>Aluno</th>';
                            echo '<th>Turma</th>';
                            echo '<th>Horário Retirada</th>';
                            echo '<th>Total</th>';
                            echo '<th>Data Pedido</th>';
                            echo '<th>Status</th>';
                            echo '<th>Ações</th>';
                            echo '</tr>';
                            echo '</thead>';
                            echo '<tbody>';
                            
                            foreach ($pedidos as $pedido) {
                                $status_class = $pedido['status'] === 'pendente' ? 'warning' : 'success';
                                $status_text = $pedido['status'] === 'pendente' ? 'Pendente' : 'Finalizado';
                                
                                echo '<tr>';
                                echo '<td><strong>#' . $pedido['id'] . '</strong></td>';
                                echo '<td>' . htmlspecialchars($pedido['nome_aluno']) . '</td>';
                                echo '<td>' . htmlspecialchars($pedido['turma']) . '</td>';
                                echo '<td>' . date('H:i', strtotime($pedido['horario_retirada'])) . '</td>';
                                echo '<td><strong>' . number_format($pedido['total']) . 'Kz </strong></td>';
                                echo '<td>' . date('d/m/Y H:i', strtotime($pedido['data_pedido'])) . '</td>';
                                echo '<td><span class="badge bg-' . $status_class . '">' . $status_text . '</span></td>';
                                echo '<td>';
                                echo '<a href="detalhe_pedidos.php?id=' . $pedido['id'] . '" class="btn btn-sm btn-info">Detalhes</a> ';
                                if ($pedido['status'] === 'pendente') {
                                    echo '<a href="admin_pedidos.php?finalizar=' . $pedido['id'] . '" class="btn btn-sm btn-success" onclick="return confirm(\'Marcar pedido como finalizado?\')">Finalizar</a>';
                                }
                                echo '</td>';
                                echo '</tr>';
                            }
                            
                            echo '</tbody>';
                            echo '</table>';
                            echo '</div>';
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>