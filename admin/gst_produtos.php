<?php
include '../includes/config.php';


// Configurações do upload
$upload_dir = '../uploads/produtos/';
$allowed_types = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
$max_size = 2 * 1024 * 1024; // 2MB

// Criar diretório se não existir
if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}

// Inicializar variáveis
$success = $error = '';
$editing = false;
$current_product = null;

// MODOS DE OPERAÇÃO
// 1. EXCLUIR PRODUTO
if (isset($_GET['excluir'])) {
    $id = intval($_GET['excluir']);
    
    // Buscar produto para pegar nome da imagem
    $stmt = $pdo->prepare("SELECT imagem FROM produtos WHERE id = ?");
    $stmt->execute([$id]);
    $produto = $stmt->fetch();
    
    if ($produto) {
        // Excluir imagem do servidor se não for a padrão
        if ($produto['imagem'] && $produto['imagem'] !== 'produto-default.png') {
            $imagem_path = $upload_dir . $produto['imagem'];
            if (file_exists($imagem_path)) {
                unlink($imagem_path);
            }
        }
        
        // Excluir do banco
        $stmt = $pdo->prepare("DELETE FROM produtos WHERE id = ?");
        if ($stmt->execute([$id])) {
            $success = "Produto excluído com sucesso!";
        } else {
            $error = "Erro ao excluir produto.";
        }
    } else {
        $error = "Produto não encontrado.";
    }
    
    // Redirecionar para evitar reenvio
    header("Location: gst_produtos.php?success=" . urlencode($success) . "&error=" . urlencode($error));
    exit;
}

// 2. EDITAR PRODUTO - Carregar dados
if (isset($_GET['editar'])) {
    $id = intval($_GET['editar']);
    $stmt = $pdo->prepare("SELECT * FROM produtos WHERE id = ?");
    $stmt->execute([$id]);
    $current_product = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($current_product) {
        $editing = true;
    } else {
        $error = "Produto não encontrado para edição.";
    }
}

// 3. SALVAR PRODUTO (Adicionar ou Editar)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $acao = $_POST['acao'];
    $nome = trim($_POST['nome']);
    $descricao = trim($_POST['descricao']);
    $preco = floatval($_POST['preco']);
    $categoria = $_POST['categoria'];
    $disponivel = isset($_POST['disponivel']) ? 1 : 0;
    
    // Validações básicas
    if (empty($nome) || $preco <= 0) {
        $error = "Preencha todos os campos corretamente!";
    } else {
        // PROCESSAR UPLOAD DE IMAGEM
        $imagem = null;
        $imagem_atual = $_POST['imagem_atual'] ?? null;
        
        if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
            $file_name = $_FILES['imagem']['name'];
            $file_tmp = $_FILES['imagem']['tmp_name'];
            $file_size = $_FILES['imagem']['size'];
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            
            // Validar tipo de arquivo
            if (!in_array($file_ext, $allowed_types)) {
                $error = "Tipo de arquivo não permitido. Use: " . implode(', ', $allowed_types);
            }
            // Validar tamanho
            elseif ($file_size > $max_size) {
                $error = "Arquivo muito grande. Máximo: 2MB";
            }
            // Se tudo ok, salvar
            else {
                // Gerar nome único
                $new_filename = uniqid() . '_' . time() . '.' . $file_ext;
                $destination = $upload_dir . $new_filename;
                
                if (move_uploaded_file($file_tmp, $destination)) {
                    $imagem = $new_filename;
                    
                    // Excluir imagem antiga se existir e não for a padrão
                    if ($acao === 'editar' && $imagem_atual && $imagem_atual !== 'produto-default.png') {
                        $old_image_path = $upload_dir . $imagem_atual;
                        if (file_exists($old_image_path)) {
                            unlink($old_image_path);
                        }
                    }
                } else {
                    $error = "Erro ao fazer upload da imagem.";
                }
            }
        } else {
            // Manter imagem atual se estiver editando
            $imagem = $acao === 'editar' ? $imagem_atual : 'produto-default.png';
        }
        
        // SE NÃO HOUVE ERRO, SALVAR NO BANCO
        if (!$error) {
            try {
                if ($acao === 'adicionar') {
                    $stmt = $pdo->prepare("INSERT INTO produtos (nome, descricao, preco, categoria, imagem, disponivel) VALUES (?, ?, ?, ?, ?, ?)");
                    $stmt->execute([$nome, $descricao, $preco, $categoria, $imagem, $disponivel]);
                    $success = "Produto adicionado com sucesso!";
                } 
                elseif ($acao === 'editar' && isset($_POST['id'])) {
                    $id = intval($_POST['id']);
                    
                    // Se não enviou nova imagem, manter a atual
                    if (!$imagem) {
                        $imagem = $imagem_atual;
                    }
                    
                    $stmt = $pdo->prepare("UPDATE produtos SET nome = ?, descricao = ?, preco = ?, categoria = ?, imagem = ?, disponivel = ? WHERE id = ?");
                    $stmt->execute([$nome, $descricao, $preco, $categoria, $imagem, $disponivel, $id]);
                    $success = "Produto atualizado com sucesso!";
                    
                    // Sair do modo edição
                    $editing = false;
                    $current_product = null;
                }
                
                // Limpar formulário após adicionar
                if ($acao === 'adicionar') {
                    $_POST = [];
                }
                
            } catch(PDOException $e) {
                $error = "Erro ao salvar produto: " . $e->getMessage();
            }
        }
    }
}

// Buscar produtos
$stmt = $pdo->query("SELECT * FROM produtos ORDER BY categoria, nome");
$produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Mensagens via GET (após redirecionamento)
if (isset($_GET['success'])) {
    $success = $_GET['success'];
}
if (isset($_GET['error'])) {
    $error = $_GET['error'];
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestão de Produtos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
   <link rel="stylesheet" href="../css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
   <?php include '../includes/sidebar.php';?>
    <style>
        .preview-img {
            max-width: 200px;
            max-height: 200px;
            border-radius: 8px;
            margin-top: 10px;
            border: 2px solid #dee2e6;
        }
        .product-image {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 5px;
        }
        .image-preview-container {
            text-align: center;
            margin: 15px 0;
        }
        .upload-area {
            border: 2px dashed #0d6efd;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            background: #f8f9fa;
            cursor: pointer;
            transition: all 0.3s;
        }
        .upload-area:hover {
            background: lightgrey;
            border-color: #0a58ca;
        }
        .upload-area i {
            font-size: 3rem;
            color: #0d6efd;
            margin-bottom: 10px;
        }
        .action-buttons {
            display: flex;
            gap: 5px;
        }
        .btn-action {
            padding: 3px 8px;
            font-size: 0.875rem;
        }
        .badge-category {
            font-size: 0.75rem;
        }
        .status-badge {
            width: 90px;
        }
        
    </style>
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
                    <a class="nav-link active item rounded" href="gst_produtos.php">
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
                <h2>
                    <i class="bi bi-cup-straw"></i> 
                    <?= $editing ? 'Editar Produto' : 'Gestão de Produtos' ?>
                    <?php if ($editing): ?>
                        <a href="gst_produtos.php" class="btn btn-secondary btn-sm ms-2">
                            <i class="bi bi-x-circle"></i> Cancelar Edição
                        </a>
                    <?php endif; ?>
                </h2>

                <!-- Mensagens -->
                <?php if ($success): ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="bi bi-check-circle"></i> <?= $success ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <?php if ($error): ?>
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="bi bi-exclamation-triangle"></i> <?= $error ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div class="row">
                    <!-- Formulário -->
                    <div class="col-md-5">
                        <div class="card mb-4">
                            <div class="card-header <?= $editing ? 'bg-warning text-dark' : 'bg-success text-white' ?>">
                                <h5 class="mb-0">
                                    <i class="bi <?= $editing ? 'bi-pencil-square' : 'bi-plus-circle' ?>"></i> 
                                    <?= $editing ? 'Editar Produto' : 'Adicionar Produto' ?>
                                </h5>
                            </div>
                            <div class="card-body">
                                <form method="POST" enctype="multipart/form-data">
                                    <input type="hidden" name="acao" value="<?= $editing ? 'editar' : 'adicionar' ?>">
                                    
                                    <?php if ($editing): ?>
                                        <input type="hidden" name="id" value="<?= $current_product['id'] ?>">
                                        <input type="hidden" name="imagem_atual" id="imagem_atual" value="<?= $current_product['imagem'] ?>">
                                    <?php endif; ?>
                                    
                                    <div class="mb-3">
                                        <label for="nome" class="form-label">Nome do Produto *</label>
                                        <input type="text" class="form-control" id="nome" name="nome" 
                                               value="<?= $editing ? htmlspecialchars($current_product['nome']) : ($_POST['nome'] ?? '') ?>" 
                                               required>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="descricao" class="form-label">Descrição</label>
                                        <textarea class="form-control" id="descricao" name="descricao" rows="2"><?= 
                                            $editing ? htmlspecialchars($current_product['descricao']) : ($_POST['descricao'] ?? '') 
                                        ?></textarea>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="preco" class="form-label">Preço (Kz) *</label>
                                            <input type="number" class="form-control" id="preco" name="preco" 
                                                   step="0.01" min="0" 
                                                   value="<?= $editing ? $current_product['preco'] : ($_POST['preco'] ?? '') ?>" 
                                                   required>
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label for="categoria" class="form-label">Categoria *</label>
                                            <select class="form-control" id="categoria" name="categoria" required>
                                                <option value="">Selecione...</option>
                                                <option value="salgados" <?= ($editing ? $current_product['categoria'] : ($_POST['categoria'] ?? '')) === 'salgados' ? 'selected' : '' ?>>Salgados</option>
                                                <option value="sanduiches" <?= ($editing ? $current_product['categoria'] : ($_POST['categoria'] ?? '')) === 'sanduiches' ? 'selected' : '' ?>>Sanduíches</option>
                                                <option value="bebidas" <?= ($editing ? $current_product['categoria'] : ($_POST['categoria'] ?? '')) === 'bebidas' ? 'selected' : '' ?>>Bebidas</option>
                                                <option value="doces" <?= ($editing ? $current_product['categoria'] : ($_POST['categoria'] ?? '')) === 'doces' ? 'selected' : '' ?>>Doces</option>
                                                <option value="outros" <?= ($editing ? $current_product['categoria'] : ($_POST['categoria'] ?? '')) === 'outros' ? 'selected' : '' ?>>Outros</option>
                                            </select>
                                        </div>
                                    </div>
                                    
                                    <!-- Disponibilidade -->
                                    <div class="mb-3 form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="disponivel" name="disponivel" 
                                               <?= ($editing ? $current_product['disponivel'] : ($_POST['disponivel'] ?? 1)) ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="disponivel">Disponível para venda</label>
                                    </div>
                                    
                                    <!-- Área de Upload -->
                                    <div class="mb-3">
                                        <label class="form-label">Imagem do Produto</label>
                                        <div class="upload-area" onclick="document.getElementById('imagem').click()">
                                            <?php if ($editing && $current_product['imagem'] && $current_product['imagem'] !== 'produto-default.png'): 
                                                $current_image_url = $upload_dir . $current_product['imagem'];
                                            ?>
                                                <i class="bi bi-image text-success"></i>
                                                <p class="mb-0">Imagem atual</p>
                                                <small class="text-success">Clique para alterar</small>
                                            <?php else: ?>
                                                <i class="bi bi-cloud-arrow-up"></i>
                                                <p class="mb-0">Clique para selecionar uma imagem</p>
                                                <small class="text-muted">Formatos: JPG, PNG, GIF, WEBP (Max: 2MB)</small>
                                            <?php endif; ?>
                                        </div>
                                        <input type="file" class="form-control d-none" id="imagem" name="imagem" 
                                               accept=".jpg,.jpeg,.png,.gif,.webp" onchange="previewImage(this)">
                                        
                                        <!-- Preview da Imagem -->
                                        <div class="image-preview-container">
                                            <?php if ($editing && $current_product['imagem'] && $current_product['imagem'] !== 'produto-default.png'): ?>
                                                <img id="imagePreview" src="<?= $current_image_url ?>" 
                                                     class="preview-img" alt="Imagem atual">
                                            <?php else: ?>
                                                <img id="imagePreview" class="preview-img d-none" alt="Preview da imagem">
                                            <?php endif; ?>
                                        </div>
                                        
                                        <?php if ($editing): ?>
                                            <small class="text-muted">Deixe em branco para manter a imagem atual.</small>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <button type="submit" class="btn <?= $editing ? 'btn-warning' : 'btn-success' ?> w-100">
                                        <i class="bi <?= $editing ? 'bi-check-circle' : 'bi-plus-circle' ?>"></i> 
                                        <?= $editing ? 'Atualizar Produto' : 'Adicionar Produto' ?>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Lista de Produtos -->
                    <div class="col-md-7">
                        <div class="card">
                            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                                <h5 class="mb-0"><i class="bi bi-list"></i> Produtos Cadastrados (<?= count($produtos) ?>)</h5>
                                <span class="badge bg-light text-primary">Total: <?= count($produtos) ?></span>
                            </div>
                            <div class="card-body">
                                <?php if (empty($produtos)): ?>
                                    <div class="alert alert-info text-center">
                                        <i class="bi bi-info-circle"></i> Nenhum produto cadastrado.
                                        <p class="mb-0 mt-2">Adicione seu primeiro produto usando o formulário ao lado.</p>
                                    </div>
                                <?php else: ?>
                                    <div class="table-responsive">
                                        <table class="table table-striped table-hover">
                                            <thead class="table-dark">
                                                <tr>
                                                    <th width="80">Imagem</th>
                                                    <th>Produto</th>
                                                    <th>Categoria</th>
                                                    <th>Preço</th>
                                                    <th>Status</th>
                                                    <th width="120">Ações</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($produtos as $produto): 
                                                    $imagem_url = !empty($produto['imagem']) && $produto['imagem'] !== 'produto-default.png' 
                                                        ? $upload_dir . $produto['imagem'] 
                                                        : 'https://via.placeholder.com/80x80/cccccc/969696?text=' . urlencode(substr($produto['nome'], 0, 2));
                                                ?>
                                                <tr>
                                                    <td>
                                                        <img src="<?= $imagem_url ?>" 
                                                             alt="<?= htmlspecialchars($produto['nome']) ?>" 
                                                             class="product-image"
                                                             onerror="this.src='https://via.placeholder.com/80x80/cccccc/969696?text=<?= urlencode(substr($produto['nome'], 0, 2)) ?>'"
                                                             data-bs-toggle="tooltip" 
                                                             title="<?= htmlspecialchars($produto['nome']) ?>">
                                                    </td>
                                                    <td>
                                                        <strong><?= htmlspecialchars($produto['nome']) ?></strong>
                                                        <?php if (!empty($produto['descricao'])): ?>
                                                            <br><small class="text-muted"><?= htmlspecialchars(substr($produto['descricao'], 0, 50)) ?>...</small>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-secondary badge-category"><?= ucfirst($produto['categoria']) ?></span>
                                                    </td>
                                                    <td>
                                                        <strong> <?= number_format($produto['preco']) ?>Kz</strong>
                                                    </td>
                                                    <td>
                                                        <span class="badge <?= $produto['disponivel'] ? 'bg-success' : 'bg-danger' ?> status-badge">
                                                            <?= $produto['disponivel'] ? 'Disponível' : 'Indisponível' ?>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <div class="action-buttons">
                                                            <a href="gst_produtos.php?editar=<?= $produto['id'] ?>" 
                                                               class="btn btn-warning btn-sm btn-action"
                                                               data-bs-toggle="tooltip" title="Editar">
                                                                <i class="bi bi-pencil"></i>
                                                            </a>
                                                            
                                                            <button onclick="confirmDelete(<?= $produto['id'] ?>, '<?= htmlspecialchars(addslashes($produto['nome'])) ?>')" 
                                                                    class="btn btn-danger btn-sm btn-action"
                                                                    data-bs-toggle="tooltip" title="Excluir">
                                                                <i class="bi bi-trash"></i>
                                                            </button>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de Confirmação de Exclusão -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title"><i class="bi bi-exclamation-triangle"></i> Confirmar Exclusão</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Tem certeza que deseja excluir o produto <strong id="productName"></strong>?</p>
                    <p class="text-danger"><small>Esta ação não pode ser desfeita. A imagem também será removida do servidor.</small></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <a href="#" id="confirmDeleteBtn" class="btn btn-danger">Excluir Produto</a>
                </div>
            </div>
        </div>
    </div>

    <script>
    // Preview da imagem selecionada
    function previewImage(input) {
        const preview = document.getElementById('imagePreview');
        const uploadArea = document.querySelector('.upload-area');
        
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.classList.remove('d-none');
                
                // Atualizar texto da área de upload
                uploadArea.innerHTML = `
                    <i class="bi bi-check-circle text-success"></i>
                    <p class="mb-0">Imagem selecionada</p>
                    <small class="text-success">${input.files[0].name}</small>
                `;
                uploadArea.style.borderColor = '#198754';
                uploadArea.style.background = '#d1e7dd';
            }
            
            reader.readAsDataURL(input.files[0]);
        }
    }
    
    // Confirmação de exclusão
    function confirmDelete(id, nome) {
        const productNameElement = document.getElementById('productName');
        const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');
        
        productNameElement.textContent = nome;
        confirmDeleteBtn.href = `gst_produtos.php?excluir=${id}`;
        
        const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
        deleteModal.show();
    }
    
    // Validação do formulário
    document.querySelector('form').addEventListener('submit', function(e) {
        const preco = document.getElementById('preco').value;
        const categoria = document.getElementById('categoria').value;
        
        if (preco <= 0) {
            e.preventDefault();
            alert('O preço deve ser maior que zero!');
            return false;
        }
        
        if (!categoria) {
            e.preventDefault();
            alert('Selecione uma categoria!');
            return false;
        }
    });
    
    // Inicializar tooltips
    document.addEventListener('DOMContentLoaded', function() {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
    </script>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>