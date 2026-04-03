<?php
session_start();

// Verificação simples de autenticação (em um sistema real, usaríamos login seguro)
$senha_admin = 'admin123'; // Senha padrão - mudar em produção
$autenticado = false;

if (isset($_POST['senha'])) {
    if ($_POST['senha'] === $senha_admin) {
        $_SESSION['admin_autenticado'] = true;
        $autenticado = true;
    } else {
        $erro_login = "Senha incorreta!";
    }
} elseif (isset($_SESSION['admin_autenticado']) && $_SESSION['admin_autenticado'] === true) {
    $autenticado = true;
}

// Logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: Admin.php');
    exit;
}

require_once '../includes/config.php';
        ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Administrativo - Jovens Metodistas</title>
    <!-- Bootstrap 5 -->
    <link rel="stylesheet" href="../css/bootstrap.min.css">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css">

    <?php include '../includes/sidebar.php' ?>
    <style>
        body {
            background-color: #f8f9fa;
        }
        .admin-header {
            background-color: #003366;
            color: white;
            padding: 40px 0;
            margin-bottom: 30px;
        }
        .stat-card {
            border-radius: 10px;
            transition: all 0.3s;
            border: none;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
        .stat-icon {
            font-size: 2.5rem;
            opacity: 0.8;
        }
        .login-container {
            max-width: 400px;
            margin: 100px auto;
            padding: 30px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .btn-logout {
            background-color: #dc3545;
            color: white;
        }
        .btn-logout:hover {
            background-color: #c82333;
            color: white;
        }
        
    </style>
</head>
<body>
    <?php if (!$autenticado): ?>
        <!-- Tela de Login -->
        <div class="login-container">
            <h2 class="text-center mb-4"><i class="bi bi-shield-lock"></i> Painel Administrativo</h2>
            <p class="text-center text-muted mb-4">Acesso restrito para administradores</p>
            
            <?php if (isset($erro_login)): ?>
                <div class="alert alert-danger"><?php echo $erro_login; ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="mb-3">
                    <label for="senha" class="form-label">Senha de Administrador</label>
                    <input type="password" class="form-control" id="senha" name="senha" required>
                </div>
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-box-arrow-in-right"></i> Entrar
                    </button>
                </div>
            </form>
            
            
        </div>
    <?php else: ?>

        <!-- Painel Administrativo -->    
 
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
                
                <a class="nav-link rounded text-danger item" href="?logout=1">
                    <i class="bi bi-box-arrow-right"></i> Sair
                </a>
                
                
            </nav>
        </div>

              <!-- Conteúdo Principal -->
        <div class="col-md-9 col-lg-10 ml-auto p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="bi bi-speedometer2"></i> Dashboard</h2>
                <span class="text-muted"><?= date('d/m/Y H:i') ?></span>
            </div>
            
            <!-- Cards de Estatísticas -->
            <div class="row mb-4">
                <div class="col-md-3 mb-3">
                    <div class="card stat-card border-primary">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h5 class="card-title text-primary">Pedidos Hoje</h5>
                                    <?php
                                    $hoje = date('Y-m-d');
                                    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM pedidos WHERE DATE(data_pedido) = ?");
                                    $stmt->execute([$hoje]);
                                    $pedidos_hoje = $stmt->fetch()['total'];
                                    ?>
                                    <h2 class="text-primary"><?= $pedidos_hoje ?></h2>
                                </div>
                                <div class="align-self-center">
                                    <i class="bi bi-cart-check text-primary" style="font-size: 2rem;"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <div class="card stat-card border-success">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h5 class="card-title text-success">Total Pedidos</h5>
                                    <?php
                                    $stmt = $pdo->query("SELECT COUNT(*) as total FROM pedidos");
                                    $total_pedidos = $stmt->fetch()['total'];
                                    ?>
                                    <h2 class="text-success"><?= $total_pedidos ?></h2>
                                </div>
                                <div class="align-self-center">
                                    <i class="bi bi-receipt text-success" style="font-size: 2rem;"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <div class="card stat-card border-warning">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h5 class="card-title text-warning">Produtos</h5>
                                    <?php
                                    $stmt = $pdo->query("SELECT COUNT(*) as total FROM produtos");
                                    $total_produtos = $stmt->fetch()['total'];
                                    ?>
                                    <h2 class="text-warning"><?= $total_produtos ?></h2>
                                </div>
                                <div class="align-self-center">
                                    <i class="bi bi-cup-straw text-warning" style="font-size: 2rem;"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <div class="card stat-card border-info">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h5 class="card-title text-info">Faturamento</h5>
                                    <?php
                                    $stmt = $pdo->query("SELECT SUM(total) as total FROM pedidos");
                                    $faturamento = $stmt->fetch()['total'] ?? 0;
                                    ?>
                                    <h2 class="text-info"> <?= number_format($faturamento) ?> Kz</h2>
                                </div>
                                <div class="align-self-center">
                                    <i class="bi bi-currency-dollar text-info" style="font-size: 2rem;"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
                
                <div class="card-body">
                    <?php
                    $stmt = $pdo->query("SELECT * FROM pedidos ORDER BY data_pedido DESC LIMIT 10");
                    $pedidos_recentes = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    
                    if (empty($pedidos_recentes)) {
                        echo '<div class="alert alert-info">Nenhum pedido encontrado.</div>';
                    } else {
                        echo '<div class="table-responsive">';
                        echo '<table class="table table-striped">';
                        echo '<thead>';
                        echo '<tr>';
                        echo '<th>ID</th>';
                        echo '<th>Aluno</th>';
                        echo '<th>Turma</th>';
                        echo '<th>Horário</th>';
                        echo '<th>Total</th>';
                        echo '<th>Data</th>';
                        echo '<th>Ações</th>';
                        echo '</tr>';
                        echo '</thead>';
                        echo '<tbody>';
                        
                        foreach ($pedidos_recentes as $pedido) {
                            echo '<tr>';
                            echo '<td>#' . $pedido['id'] . '</td>';
                            echo '<td>' . htmlspecialchars($pedido['nome_aluno']) . '</td>';
                            echo '<td>' . htmlspecialchars($pedido['turma']) . '</td>';
                            echo '<td>' . date('H:i', strtotime($pedido['horario_retirada'])) . '</td>';
                            echo '<td> ' . number_format($pedido['total']) . ' Kz</td>';
                            echo '<td>' . date('d/m H:i', strtotime($pedido['data_pedido'])) . '</td>';
                            echo '<td>';
                            echo '<a href="admin_pedidos.php?id=' . $pedido['id'] . '" class="btn btn-sm btn-info">Ver</a>';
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
    <?php endif; ?>
</div>
</div>
    

    <!-- Bootstrap JS -->
    <script src="../js/bootstrap.bundle.min.js"></script>
    

</body>
</html>