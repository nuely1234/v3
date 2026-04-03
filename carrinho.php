
  <?php include 'includes/header.php'; ?>
<head>
    <title>DegustaWeb</title>
</head>
<div class="container mt-4">
    <h1 class="mb-4"><i class="bi bi-cart3"></i> Lista de pedidos</h1>
    
    <div id="carrinho-itens">
        <!-- Os itens serão carregados aqui-->
</div>
    
    <div class="row mt-4">
        <div class="col-md-6">
            <a href="cardapio.php" class="btn btn-outline-primary"> < Comprando</a>
        </div>
        <div class="col-md-6 text-end">
            <div class="card bg-light">
                <div class="card-body">
                    <h4 id="total-carrinho" class="mb-3">Total: 0,00Kz</h4>
                    <button type="button" id="confirm-btn" class="btn btn-success btn-finalizar">
                      <a href="finalizador.php" style="text-decoration: none; color: white;">Confirmar Pedido</a> </button>
                    <button type="button" id="cancel-btn" class="btn btn-danger"><a href="cardapio.php" style="text-decoration: none; color: white;" onclick="localStorage.removeItem('carrinho');">Cancelar</a> </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>

// Carregar itens do carrinho
function carregarCarrinho() {
    const carrinho = JSON.parse(localStorage.getItem('carrinho')) || [];
    const container = document.getElementById('carrinho-itens');
    const totalElement = document.getElementById('total-carrinho');
    const btnFinalizar = document.getElementById('btn-finalizar');
    
    if (carrinho.length === 0) {
        container.innerHTML = `
            <div class="alert alert-info text-center">
                <i class="bi bi-cart-x" style="font-size: 3rem;"></i>
                <h4 class="mt-3">Seu carrinho está vazio</h4>
                <p>Adicione alguns itens deliciosos do nosso cardápio!</p>
                <a href="cardapio.php" class="btn btn-primary">Ver Cardápio</a>
            </div>
        `;
        totalElement.textContent = 'Total: 0,00 Kz';
        btnFinalizar.style.display = 'none';
        return;
    }
    
    let html = '';
    let total = 0;
    
    carrinho.forEach(item => {
        const subtotal = item.preco * item.quantidade;
        total += subtotal;
        
        html += `
        <div class="card mb-3">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <h5 class="mb-1">${item.nome}</h5>
                        <p class="text-muted mb-0">Kz ${item.preco.toFixed(2)} cada</p>
                    </div>
                    <div class="col-md-3">
                        <div class="input-group">
                            <button class="btn btn-outline-secondary" onclick="alterarQuantidade(${item.id}, ${item.quantidade - 1})">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-dash" viewBox="0 0 16 16">
  <path d="M4 8a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 0 1h-7A.5.5 0 0 1 4 8"/>
</svg>
                            </button>
                            <input type="number" class="form-control text-center" value="${item.quantidade}" min="1" readonly>
                            <button class="btn btn-outline-secondary" onclick="alterarQuantidade(${item.id}, ${item.quantidade + 1})">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-plus" viewBox="0 0 16 16">
  <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"/>
</svg>
                            </button>
                        </div>
                    </div>
                    <div class="col-md-2 text-end">
                        <h5 class="text-success"> ${subtotal.toFixed(2)} Kz</h5>
                    </div>
                    <div class="col-md-1 text-end">
                        <button class="btn btn-danger btn-sm" onclick="removerItem(${item.id})" title="Remover item">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
  <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z"/>
  <path d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z"/>
</svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        `;
    });
    
    container.innerHTML = html;
    totalElement.textContent = `Total: ${total.toFixed(2)} Kz`;
    btnFinalizar.style.display = 'block';
}

function alterarQuantidade(id, novaQuantidade) {
    let carrinho = JSON.parse(localStorage.getItem('carrinho')) || [];
    const itemIndex = carrinho.findIndex(item => item.id == id);
    
    if (itemIndex !== -1) {
        if (novaQuantidade <= 0) {
            carrinho.splice(itemIndex, 1);
        } else {
            carrinho[itemIndex].quantidade = novaQuantidade;
        }
        
        localStorage.setItem('carrinho', JSON.stringify(carrinho));
        carregarCarrinho();
        atualizarBadgeCarrinho();
    }
}

function removerItem(id) {
    let carrinho = JSON.parse(localStorage.getItem('carrinho')) || [];
    carrinho = carrinho.filter(item => item.id != id);
    localStorage.setItem('carrinho', JSON.stringify(carrinho));
    carregarCarrinho();
    atualizarBadgeCarrinho();
}

function atualizarBadgeCarrinho() {
    const carrinho = JSON.parse(localStorage.getItem('carrinho')) || [];
    const totalItens = carrinho.reduce((sum, item) => sum + item.quantidade, 0);
    document.querySelector('.carrinho-badge').textContent = totalItens;
}

// Carregar carrinho quando a página abrir
document.addEventListener('DOMContentLoaded', carregarCarrinho);

</script>

<?php include 'includes/footer.php'; ?> 