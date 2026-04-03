
<!DOCTYPE html>
<html lang="pt">
<head>


    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    
    <title>DegustaWeb</title>
</head>
<body>

    <?php 
include 'includes/config.php';
include 'includes/header.php';

if ($_POST) {
    // Processar pedido
    $nome = $_POST['nome'];
    $turma = $_POST['turma'];
    $horario = $_POST['horario'];
    $itens = json_decode($_POST['itens'], true);
    $total = $_POST['total'];
    
    try {
        // Inserir pedido
        $stmt = $pdo->prepare("INSERT INTO pedidos (nome_aluno, turma, horario_retirada, total) VALUES (?, ?, ?, ?)");
        $stmt->execute([$nome, $turma, $horario, $total]);
        $pedido_id = $pdo->lastInsertId();
        
        // Inserir itens do pedido
        $stmt = $pdo->prepare("INSERT INTO pedido_itens (pedido_id, produto_id, quantidade, preco_unitario) VALUES (?, ?, ?, ?)");
        
        foreach ($itens as $item) {
            $stmt->execute([$pedido_id, $item['id'], $item['quantidade'], $item['preco']]);
        }
        
        // Limpar carrinho
        echo '<script>localStorage.removeItem("carrinho");</script>';
        
        // Redirecionar para confirmação
        header("Location: confirmacao.php?id=" . $pedido_id);
        exit;
        
    } catch(PDOException $e) {
        echo "<div class='alert alert-danger'>Erro ao processar pedido: " . $e->getMessage() . "</div>";
    }
}
?>

<div class="container mt-4">
    <h2>Finalizar Pedido</h2>
    
    <form id="form-finalizar" method="POST">
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Dados do Aluno</h5>
                        
                        <div class="mb-3">
                            <label for="nome" class="form-label">Nome Completo</label>
                            <input type="text" class="form-control" id="nome" name="nome" required placeholder="Digite seu nome...">
                        </div>
                        
                        <div class="mb-3">
                            <label for="turma" class="form-label">Classe e turma</label>
                            <input type="text" class="form-control" id="turma" name="turma" required placeholder="exemplo: 7 classe - turma A">
                        </div>
                        
                        <div class="mb-3">
                            <label for="horario" class="form-label">Horário de Retirada</label>
                            <select class="form-control" id="horario" name="horario" required>
                                <option value="">Selecione...</option>
                                <option value="10:00:00">Intervalo da Manhã (10:00)</option>
                                <option value="12:00:00">Almoço (12:00)</option>
                                <option value="15:00:00">Intervalo da Tarde (15:00)</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Resumo do Pedido</h5>
                        <div id="resumo-pedido">
                            <!-- Resumo será preenchido via JavaScript -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="mt-4 text-end">
            <button type="submit" class="btn btn-success btn-lg">Finalizar Pedido</button>
            <button type="button" id="cancel-btn" class="btn btn-danger"><a href="cardapio.php" style="text-decoration: none; color: white;" onclick="localStorage.removeItem('carrinho');">Cancelar</a> </button>
        </div>
        
        <input type="hidden" name="itens" id="input-itens">
        <input type="hidden" name="total" id="input-total">
    </form>
</div>
<?php include 'includes/footer.php'; ?>
</body>
</html>


<script>
document.addEventListener('DOMContentLoaded', function() {
    const carrinho = JSON.parse(localStorage.getItem('carrinho')) || [];
    
    if (carrinho.length === 0) {
        alert('Seu carrinho está vazio!');
        window.location.href = 'cardapio.php';
        return;
    }
    
    // Preencher resumo
    let html = '';
    let total = 0;
    
    carrinho.forEach(item => {
        const subtotal = item.preco * item.quantidade;
        total += subtotal;
        
        html += `
            <div class="d-flex justify-content-between">
                <span>${item.nome} x${item.quantidade}</span>
                <span> ${subtotal.toFixed(2)} Kz</span>
            </div>
        `;
    });
    
    html += `<hr><div class="d-flex justify-content-between"><strong>Total</strong><strong> ${total.toFixed(2)} Kz</strong></div>`;
    document.getElementById('resumo-pedido').innerHTML = html;
    
    // Preencher campos hidden
    document.getElementById('input-itens').value = JSON.stringify(carrinho);
    document.getElementById('input-total').value = total;
});

</script>

