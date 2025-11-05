<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Padoca Real - Loja Online</title>
    <link rel="stylesheet" href="./assets/style.css">
</head>
<body>
    <div class="main-bg">
        <nav class="navbar">
            <img src="logo_pão.png" alt="Logo Padoca" class="logo-navbar">
            <span class="navbar-title">Padoca Real</span>
            <div style="margin-left:auto; display:flex; gap:28px; align-items:center;">
                <a href="index.php" style="color:#fff; text-decoration:none; font-weight:700;">Início</a>
                <a href="#produtos" style="color:#fff; text-decoration:none; font-weight:700;">Catálogo</a>
                <button id="sacola-btn" class="sacola-btn">
                    <span>🧺</span>
                    <span id="sacola-count">0</span>
                </button>
                <a href="#sacola" style="color:#fff; text-decoration:none; font-weight:700;">Sacola</a>
                <a href="listar.php" style="color:#fff; text-decoration:none; font-weight:700;">Ver Produtos</a>
                <a href="#acesso" style="color:#fff; text-decoration:none; font-weight:700;">Acesso</a>
            </div>
        </nav>
        <section class="hero">
            <div class="hero-content">
                <h2>Seja bem-vindo à Padoca Real!</h2>
                <p>Pães, doces e delícias frescas todos os dias. Veja nosso catálogo e faça seu pedido!</p>
            </div>
        </section>
        <div class="produtos-grid destaque-grid">
            <div class="produto-card">
                <img src="./assets/paofrances.png" alt="Pão Francês" class="produto-img">
                <h3>Pão Francês</h3>
                <p class="preco">R$ 0,90</p>
                <p class="descricao">Clássico pão francês, crocante e macio</p>
                <div class="qtd-controls">
                    <button class="menos">-</button>
                    <input type="number" class="input-qtd" value="1" min="1">
                    <button class="mais">+</button>
                </div>
                <button class="btn-adicionar" onclick="adicionarSacola('Pão Francês', 0.90, this)">Adicionar à Sacola</button>
            </div>
            <div class="produto-card">
                <img src="./assets/sonho.png" alt="Sonho" class="produto-img">
                <h3>Sonho</h3>
                <p class="preco">R$ 4,80</p>
                <p class="descricao">Sonho recheado com creme de baunilha</p>
                <div class="qtd-controls">
                    <button class="menos">-</button>
                    <input type="number" class="input-qtd" value="1" min="1">
                    <button class="mais">+</button>
                </div>
                <button class="btn-adicionar" onclick="adicionarSacola('Sonho', 4.80, this)">Adicionar à Sacola</button>
            </div>
            <div class="produto-card">
                <img src="./assets/baguete.png" alt="Baguete" class="produto-img">
                <h3>Baguete</h3>
                <p class="preco">R$ 3,20</p>
                <p class="descricao">Baguete artesanal com casca crocante</p>
                <div class="qtd-controls">
                    <button class="menos">-</button>
                    <input type="number" class="input-qtd" value="1" min="1">
                    <button class="mais">+</button>
                </div>
                <button class="btn-adicionar" onclick="adicionarSacola('Baguete', 3.20, this)">Adicionar à Sacola</button>
            </div>
            <div class="produto-card">
                <img src="./assets/croissant.png" alt="Croissant" class="produto-img">
                <h3>Croissant</h3>
                <p class="preco">R$ 5,20</p>
                <p class="descricao">Croissant amanteigado, leve e folhado</p>
                <div class="qtd-controls">
                    <button class="menos">-</button>
                    <input type="number" class="input-qtd" value="1" min="1">
                    <button class="mais">+</button>
                </div>
                <button class="btn-adicionar" onclick="adicionarSacola('Croissant', 5.20, this)">Adicionar à Sacola</button>
            </div>
            <div class="produto-card">
                <img src="./assets/pao.png" alt="Pão Doce" class="produto-img">
                <h3>Pão Doce</h3>
                <p class="preco">R$ 2,70</p>
                <p class="descricao">Pão doce com cobertura de açúcar</p>
                <div class="qtd-controls">
                    <button class="menos">-</button>
                    <input type="number" class="input-qtd" value="1" min="1">
                    <button class="mais">+</button>
                </div>
                <button class="btn-adicionar" onclick="adicionarSacola('Pão Doce', 2.70, this)">Adicionar à Sacola</button>
            </div>
            <div class="produto-card">
                <img src="./assets/brigadeiro.png" alt="Brigadeiro" class="produto-img">
                <h3>Brigadeiro</h3>
                <p class="preco">R$ 3,80</p>
                <p class="descricao">Brigadeiro gourmet com chocolate premium</p>
                <div class="qtd-controls">
                    <button class="menos">-</button>
                    <input type="number" class="input-qtd" value="1" min="1">
                    <button class="mais">+</button>
                </div>
                <button class="btn-adicionar" onclick="adicionarSacola('Brigadeiro', 3.80, this)">Adicionar à Sacola</button>
            </div>
        </div>
    </section>
    </div>
    <div id="sacola-modal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Sua Sacola</h2>
                <span class="close" onclick="fecharSacola()">&times;</span>
            </div>
            <div class="modal-body">
                <div id="sacola-items"></div>
                <div class="sacola-total">
                    <strong>Total: R$ <span id="total-sacola">0,00</span></strong>
                </div>
                <div class="sacola-actions">
                    <button class="btn-limpar" onclick="limparSacola()">Esvaziar Sacola</button>
                    <button class="btn-finalizar" onclick="finalizarCompra()">Finalizar Compra</button>
                </div>
            </div>
        </div>
    </div>
    <div id="notificacao" class="notificacao"></div>
    <script src="script.js"></script>
</body>
</html>
