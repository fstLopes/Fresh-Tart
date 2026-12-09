<?php
$tituloPagina = 'Carrinho | A Fresh Tart';
$classeBody = 'ft-pagina-estampa';
?>
<?php include __DIR__ . '/../layout/header.php'; ?>

<main class="ft-detalhe py-5">
    <div class="container">
        <div class="ft-carrinho-cartao mx-auto p-4 p-md-5">
            <h1 class="ft-titulo ft-carrinho-h1 mb-2">Seu carrinho</h1>

            <div id="ftCarrinho" aria-live="polite">
                <?php if (!$carrinho['itens']): ?>
                    <div class="ft-carrinho-vazio text-center">
                        <i class="bi bi-bag ft-carrinho-vazio-icone" aria-hidden="true"></i>
                        <h2 class="ft-titulo ft-carrinho-titulo mt-3">Seu carrinho está vazio</h2>
                        <p class="ft-texto text-center">Escolha seus doces no cardápio e clique em "Adicionar".</p>
                        <a href="<?= BASE_URL ?>/cardapio" class="btn ft-btn-login px-4">Ver o cardápio</a>

                        <a href="<?= BASE_URL ?>/cardapio" class="ft-carrinho-folha d-block mx-auto mt-4" aria-label="Abrir o cardápio">
                            <img src="<?= BASE_URL ?>/views/img/cardapio-folha.jpg" alt="Cardápio impresso da A Fresh Tart" class="img-fluid">
                        </a>
                    </div>
                <?php else: ?>
                    <ul class="list-unstyled mb-0">
                        <?php foreach ($carrinho['itens'] as $item): ?>
                            <li class="ft-carrinho-item">
                                <a href="<?= BASE_URL ?>/produto?id=<?= $item['id'] ?>" class="ft-carrinho-foto" tabindex="-1" aria-hidden="true">
                                    <?php if ($foto = Upload::url($item['imagem'])): ?>
                                        <img src="<?= $foto ?>" alt="">
                                    <?php else: ?>
                                        <i class="bi bi-image"></i>
                                    <?php endif; ?>
                                </a>

                                <div class="ft-carrinho-meio">
                                    <a href="<?= BASE_URL ?>/produto?id=<?= $item['id'] ?>" class="ft-carrinho-nome"><?= htmlspecialchars($item['produto']) ?></a>

                                    <div class="ft-carrinho-qtd" role="group" aria-label="Quantidade de <?= htmlspecialchars($item['produto']) ?>">
                                        <form method="post" action="<?= BASE_URL ?>/carrinho/atualizar" data-carrinho-form>
                                            <input type="hidden" name="id" value="<?= $item['id'] ?>">
                                            <input type="hidden" name="acao" value="menos">
                                            <button type="submit" class="ft-qtd-sinal"
                                                aria-label="<?= $item['quantidade'] > 1 ? 'Diminuir' : 'Tirar do carrinho' ?>">-</button>
                                        </form>
                                        <span class="ft-qtd-numero"><?= $item['quantidade'] ?></span>
                                        <form method="post" action="<?= BASE_URL ?>/carrinho/atualizar" data-carrinho-form>
                                            <input type="hidden" name="id" value="<?= $item['id'] ?>">
                                            <input type="hidden" name="acao" value="mais">
                                            <button type="submit" class="ft-qtd-sinal" aria-label="Aumentar"
                                                <?= $item['quantidade'] >= Carrinho::MAX_POR_ITEM ? 'disabled' : '' ?>>+</button>
                                        </form>
                                    </div>

                                    <form method="post" action="<?= BASE_URL ?>/carrinho/remover" data-carrinho-form>
                                        <input type="hidden" name="id" value="<?= $item['id'] ?>">
                                        <button type="submit" class="ft-carrinho-remover" aria-label="Remover <?= htmlspecialchars($item['produto']) ?>">Remover</button>
                                    </form>
                                </div>

                                <span class="ft-carrinho-subtotal"><?= Carrinho::reais($item['subtotal']) ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>

                    <div class="ft-carrinho-soma">
                        <span>Total</span>
                        <span class="ft-carrinho-soma-linha" aria-hidden="true"></span>
                        <span><?= Carrinho::reais($carrinho['total']) ?></span>
                    </div>

                    <form method="post" action="<?= BASE_URL ?>/carrinho/finalizar" class="mt-4">
                        <button type="submit" class="btn ft-btn-finalizar d-block mx-auto">
                            Finalizar <i class="bi bi-arrow-right" aria-hidden="true"></i>
                        </button>
                    </form>
                    <div class="text-center mt-3">
                        <a href="<?= BASE_URL ?>/cardapio" class="ft-carrinho-continuar">Continuar comprando</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>


<script>
    (function () {
        var area = document.getElementById('ftCarrinho');

        area.addEventListener('submit', function (evento) {
            var form = evento.target;
            if (!form.hasAttribute('data-carrinho-form') || !window.fetch) {
                return;
            }
            evento.preventDefault();
            area.classList.add('ft-carrinho-carregando');

            fetch(form.action, { method: 'POST', body: new FormData(form) })
                .then(function (resposta) { return resposta.text(); })
                .then(function (html) {
                    var nova = new DOMParser().parseFromString(html, 'text/html');
                    var novaArea = nova.getElementById('ftCarrinho');
                    var novoContador = nova.querySelector('.ft-sacola-contador');
                    if (!novaArea) {
                        throw new Error('resposta inesperada');
                    }
                    area.innerHTML = novaArea.innerHTML;
                    if (novoContador && window.ftAtualizarSacola) {
                        window.ftAtualizarSacola(Number(novoContador.dataset.quantidade));
                    }
                })
                .catch(function () {
                    form.submit();
                })
                .finally(function () {
                    area.classList.remove('ft-carrinho-carregando');
                });
        });
    })();
</script>

<?php include __DIR__ . '/../layout/footer.php'; ?>

