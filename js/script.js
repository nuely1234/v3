

class Carrinho {
    constructor() {
        this.itens = JSON.parse(localStorage.getItem('carrinho')) || [];
        this.atualizarCarrinho();
    }

    adicionarItem(produto) {
        const itemExistente = this.itens.find(item => item.id === produto.id);
        
        if (itemExistente) {
            itemExistente.quantidade++;
        } else {
            this.itens.push({
                ...produto,
                quantidade: 1
            });
        }
        
        this.salvar();
        this.atualizarCarrinho();
        this.mostrarNotificacao(`${produto.nome} adicionado ao carrinho!`);
    }

    removerItem(id) {
        this.itens = this.itens.filter(item => item.id !== id);
        this.salvar();
        this.atualizarCarrinho();
    }

    atualizarQuantidade(id, quantidade) {
        if (quantidade <= 0) {
            this.removerItem(id);
            return;
        }

        const item = this.itens.find(item => item.id === id);
        if (item) {
            item.quantidade = quantidade;
            this.salvar();
            this.atualizarCarrinho();
        }
    }


    calcularTotal() {
        return this.itens.reduce((total, item) => total + (item.preco * item.quantidade), 0);
    }

    salvar() {
        localStorage.setItem('carrinho', JSON.stringify(this.itens));
    }

    atualizarCarrinho() {
        const badge = document.querySelector('.carrinho-badge');
        if (badge) {
            badge.textContent = this.itens.reduce((total, item) => total + item.quantidade, 0);
        }
    }

    mostrarNotificacao(mensagem) {
        // Criar notificação Bootstrap
        const alert = document.createElement('div');
        alert.className = 'alert alert-success alert-dismissible fade show position-fixed';
        alert.style.top = '20px';
        alert.style.right = '20px';
        alert.style.zIndex = '9999';
        alert.innerHTML = `
            ${mensagem}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        document.body.appendChild(alert);

        setTimeout(() => {
            alert.remove();
        }, 3000);
    }
}

// Inicializar carrinho
const carrinho = new Carrinho();

// Event listeners
document.addEventListener('DOMContentLoaded', function() {
    // Botões de adicionar
    document.querySelectorAll('.btn-adicionar').forEach(button => {
        button.addEventListener('click', function() {
            const produto = {
                id: this.dataset.id,
                nome: this.dataset.nome,
                preco: parseInt(this.dataset.preco)
            };
            carrinho.adicionarItem(produto);
        });
    });
});

