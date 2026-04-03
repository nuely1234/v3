<?php 
include 'includes/config.php';
include 'includes/header.php';

// Buscar produtos disponíveis do banco
$stmt = $pdo->query("SELECT * FROM produtos WHERE disponivel = 1 ORDER BY categoria, nome");
$produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Organizar por categoria
$produtos_por_categoria = [];
foreach ($produtos as $produto) {
    $categoria = $produto['categoria'] ?? 'Outros';
    $produtos_por_categoria[$categoria][] = $produto;
}

// Definir cores e ícones para cada categoria
$categorias_info = [
    'salgados' => [
        'nome' => 'Salgados',
        'icone' => 'bi bi-bread-slice',
        'cor' => '#ff6b35',
        'cor_bg' => '#fff3e0'
    ],
    'sanduiches' => [
        'nome' => 'Sanduíches',
        'icone' => 'bi bi-sandwich',
        'cor' => '#4ecdc4',
        'cor_bg' => '#e0f7fa'
    ],
    'bebidas' => [
        'nome' => 'Bebidas',
        'icone' => 'bi bi-cup-straw',
        'cor' => '#45b7d1',
        'cor_bg' => '#e3f2fd'
    ],
    'doces' => [
        'nome' => 'Doces',
        'icone' => 'bi bi-cake2',
        'cor' => '#ffbe0b',
        'cor_bg' => '#fff9c4'
    ],
    'outros' => [
        'nome' => 'Outros',
        'icone' => 'bi bi-dots',
        'cor' => '#9d4edd',
        'cor_bg' => '#f3e5f5'
    ]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <!-- Bootstrap 5 -->
      <link rel="stylesheet" href="css/bootstrap.min.css">
      <link rel="stylesheet" href="css/bootstrap-icons.css">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css">
    <title>Document</title>
</head>
<body>
    
</body>
</html>

<div class="container mt-4">

    <!-- Cardápio por Categoria -->
    <?php if (empty($produtos_por_categoria)): ?>
        <div class="alert alert-info text-center py-5">
            <i class="bi bi-info-circle display-4 d-block mb-3"></i>
            <h3>Cardápio em manutenção</h3>
            <p class="lead">Estamos preparando novidades deliciosas para você!</p>
            <p>Volte em breve ou entre em contato com a cantina.</p>
        </div>
    <?php else: ?>
        <?php foreach ($produtos_por_categoria as $categoria_key => $produtos_categoria): 
            $info = $categorias_info[$categoria_key] ?? $categorias_info['outros'];
        ?>
        <div id="cat-<?= $categoria_key ?>" class="mb-5 pt-4">
            <!-- Cabeçalho da Categoria -->
            <div class="category-header mb-4" style="border-left: 5px solid <?= $info['cor'] ?>; padding-left: 15px; background: <?= $info['cor_bg'] ?>; border-radius: 8px; padding: 15px;">
                <div class="d-flex align-items-center">
                    <div class="category-icon me-3" style="background: <?= $info['cor'] ?>; width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        <i class="bi <?= $info['icone'] ?> text-white fs-4"></i>
                    </div>
                    <div>
                        <h2 class="mb-1"><?= $info['nome'] ?></h2>
                        <p class="text-muted mb-0"><?= count($produtos_categoria) ?> opções disponíveis</p>
                    </div>
                </div>
            </div>
            
            <!-- Produtos da Categoria -->
            <div class="row">
                <?php foreach ($produtos_categoria as $produto): 
                    // Definir URL da imagem
                    if (!empty($produto['imagem']) && $produto['imagem'] !== 'produto-default.png') {
                        $imagem_url = 'uploads/produtos/' . $produto['imagem'];
                        $imagem_existe = file_exists($imagem_url);
                    } else {
                        $imagem_existe = false;
                    }
                ?>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card h-100 produto-card shadow-sm border-0">
                        <!-- Imagem do Produto -->
                        <div class="product-image-container position-relative">
                            <?php if ($imagem_existe): ?>
                                <img src="<?= $imagem_url ?>" 
                                     alt="<?= htmlspecialchars($produto['nome']) ?>" 
                                     class="card-img-top product-image"
                                     onerror="this.src='https://via.placeholder.com/300x200/cccccc/969696?text=<?= urlencode(substr($produto['nome'], 0, 20)) ?>'">
                            <?php else: ?>
                                <img src="https://via.placeholder.com/300x200/<?= substr($info['cor'], 1) ?>/ffffff?text=<?= urlencode($produto['nome']) ?>" 
                                     alt="<?= htmlspecialchars($produto['nome']) ?>" 
                                     class="card-img-top product-image">
                            <?php endif; ?>
                            
                            <!-- Badge de Categoria -->
                            <div class="position-absolute top-0 end-0 m-2">
                                <span class="badge" style="background: <?= $info['cor'] ?>; color: white;">
                                    <?= $info['nome'] ?>
                                </span>
                            </div>
                            
                            <!-- Efeito hover -->
                            <div class="image-overlay"></div>
                        </div>
                        
                        <!-- Corpo do Card -->
                        <div class="card-body d-flex flex-column">
                            <div class="mb-2">
                                <h5 class="card-title mb-1"><?= htmlspecialchars($produto['nome']) ?></h5>
                                <?php if (!empty($produto['descricao'])): ?>
                                    <p class="card-text text-muted small mb-2"><?= htmlspecialchars($produto['descricao']) ?></p>
                                <?php endif; ?>
                            </div>
                            
                            <div class="mt-auto">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <span class="h4 text-success fw-bold mb-0"> <?= number_format($produto['preco']) ?>Kz</span>
                                        <?php if ($produto['preco'] < 5): ?>
                                            <small class="text-success d-block"><i class="bi bi-tag"></i> Preço baixo</small>
                                        <?php endif; ?>
                                    </div>
                                    <button class="btn btn-primary btn-adicionar" 
                                            data-id="<?= $produto['id'] ?>"
                                            data-nome="<?= htmlspecialchars($produto['nome']) ?>"
                                            data-preco="<?= $produto['preco'] ?>"
                                            data-imagem="<?= $imagem_existe ? $imagem_url : '' ?>">
                                        <i class="bi bi-cart-plus"></i> Adicionar
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Efeito de Adicionado -->
                        <div class="card-added-feedback" style="display: none;">
                            <div class="text-center py-2 bg-success text-white rounded-bottom">
                                <i class="bi bi-check-circle me-1"></i> Adicionado ao carrinho!
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
    
    

<style>
/* Estilos para o Cardápio */
.card-menu-banner {
    background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
    color: white;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(13, 110, 253, 0.2);
}

.cart-summary {
    background: rgba(255, 255, 255, 0.1);
    padding: 15px;
    border-radius: 10px;
    backdrop-filter: blur(10px);
}

.product-image-container {
    height: 200px;
    overflow: hidden;
    border-radius: 10px 10px 0 0;
    position: relative;
}

.product-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.image-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(to bottom, transparent 50%, rgba(0,0,0,0.1));
    opacity: 0;
    transition: opacity 0.3s ease;
}

.produto-card {
    transition: all 0.3s ease;
    border-radius: 15px;
    overflow: hidden;
}

.produto-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.1) !important;
}

.produto-card:hover .product-image {
    transform: scale(1.05);
}

.produto-card:hover .image-overlay {
    opacity: 1;
}

/* Badge animado */
.badge {
    transition: all 0.3s ease;
}

.badge:hover {
    transform: scale(1.1);
}

/* Categorias fixas para mobile */
@media (max-width: 768px) {
    .category-header {
        position: sticky;
        top: 56px; /* altura da navbar */
        z-index: 1020;
        margin-top: -1rem;
        margin-left: -1rem;
        margin-right: -1rem;
        border-radius: 0 !important;
        padding: 10px 15px !important;
    }
    
    .product-image-container {
        height: 180px;
    }
}

/* Animações */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.produto-card {
    animation: fadeInUp 0.5s ease forwards;
    opacity: 0;
}

.produto-card:nth-child(1) { animation-delay: 0.1s; }
.produto-card:nth-child(2) { animation-delay: 0.2s; }
.produto-card:nth-child(3) { animation-delay: 0.3s; }
.produto-card:nth-child(4) { animation-delay: 0.4s; }
.produto-card:nth-child(5) { animation-delay: 0.5s; }
.produto-card:nth-child(6) { animation-delay: 0.6s; }

/* Feedback visual ao adicionar */
.produto-card.added {
    animation: pulse 0.5s ease;
}

@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.02); }
    100% { transform: scale(1); }
}
</style>

<script>
// Adicionar feedback visual ao adicionar item
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.btn-adicionar').forEach(button => {
        button.addEventListener('click', function() {
            const card = this.closest('.produto-card');
            const feedback = card.querySelector('.card-added-feedback');
            
            // Mostrar feedback
            feedback.style.display = 'block';
            card.classList.add('added');
            
            // Ocultar feedback após 2 segundos
            setTimeout(() => {
                feedback.style.display = 'none';
                card.classList.remove('added');
            }, 950);
        });
    });
    
    // Smooth scroll para categorias
    document.querySelectorAll('a[href^="#cat-"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            const targetElement = document.querySelector(targetId);
            
            if (targetElement) {
                window.scrollTo({
                    top: targetElement.offsetTop - 80,
                    behavior: 'smooth'
                });
            }
        });
    });
});
</script>
<script src="js/bootstrap-icons.json"></script>
<?php include 'includes/footer.php'; ?>