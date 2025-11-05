function atualizarSacolaVisual() {
    const sacola = JSON.parse(localStorage.getItem('sacola') || '[]');
    document.getElementById('sacola-count').textContent = sacola.reduce((s, item) => s + item.qtd, 0);
}
function adicionarSacola(nome, preco, btn) {
    const card = btn.closest('.produto-card');
    const qtd = parseInt(card.querySelector('.input-qtd').value) || 1;
    let sacola = JSON.parse(localStorage.getItem('sacola') || '[]');
    const idx = sacola.findIndex(p => p.nome === nome);
    if (idx >= 0) {
        sacola[idx].qtd += qtd;
    } else {
        sacola.push({ nome, preco, qtd });
    }
    localStorage.setItem('sacola', JSON.stringify(sacola));
    atualizarSacolaVisual();
    mostrarNotificacaoSacola(nome + ' adicionado à sacola!');
}
function mostrarNotificacaoSacola(msg) {
    const n = document.getElementById('notificacao');
    n.textContent = msg;
    n.style.display = 'block';
    setTimeout(() => { n.style.display = 'none'; }, 1800);
}
document.addEventListener('DOMContentLoaded', function() {
    atualizarSacolaVisual();
    document.querySelectorAll('.qtd-controls').forEach(ctrl => {
        const input = ctrl.querySelector('input');
        ctrl.querySelector('.menos').onclick = () => {
            let v = parseInt(input.value) || 1;
            if (v > 1) input.value = v - 1;
        };
        ctrl.querySelector('.mais').onclick = () => {
            let v = parseInt(input.value) || 1;
            input.value = v + 1;
        };
    });
    document.getElementById('sacola-btn').onclick = abrirSacola;
});
function abrirSacola() {
    const modal = document.getElementById('sacola-modal');
    const itemsDiv = document.getElementById('sacola-items');
    const sacola = JSON.parse(localStorage.getItem('sacola') || '[]');
    let html = '';
    let total = 0;
    if (sacola.length === 0) {
        html = '<p>Sua sacola está vazia.</p>';
    } else {
        html = '<ul style="padding-left:0;">';
        sacola.forEach(item => {
            html += `<li style='margin-bottom:10px;list-style:none;'>${item.nome} x${item.qtd} <span style='float:right;'>R$ ${(item.preco*item.qtd).toFixed(2)}</span></li>`;
            total += item.preco * item.qtd;
        });
        html += '</ul>';
    }
    itemsDiv.innerHTML = html;
    document.getElementById('total-sacola').textContent = total.toFixed(2);
    modal.style.display = 'block';
}
function fecharSacola() {
    document.getElementById('sacola-modal').style.display = 'none';
}
function limparSacola() {
    localStorage.removeItem('sacola');
    atualizarSacolaVisual();
    abrirSacola();
}
function finalizarCompra() {
    const sacola = JSON.parse(localStorage.getItem('sacola') || '[]');
    if (sacola.length === 0) {
        mostrarNotificacaoSacola('Sacola vazia!');
        return;
    }
    fetch('create_pedido.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ itens: sacola })
    })
    .then(res => res.json())
    .then(data => {
        if (data.sucesso) {
            localStorage.removeItem('sacola');
            atualizarSacolaVisual();
            fecharSacola();
            mostrarNotificacaoSacola('Compra realizada com sucesso!');
            setTimeout(() => {
                window.location.href = 'listar.php';
            }, 1200);
        } else {
            mostrarNotificacaoSacola('Erro ao finalizar compra: ' + (data.erro || ''));
        }
    })
    .catch(() => mostrarNotificacaoSacola('Erro ao conectar ao servidor!'));
}