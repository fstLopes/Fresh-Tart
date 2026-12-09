<?php $tituloPagina = 'Cardápio | A Fresh Tart'; ?>
<?php include __DIR__ . '/../layout/header.php'; ?>

<main>
    <section class="ft-hero ft-hero-cardapio">
        <div class="ft-folha-cardapio" tabindex="0" aria-label="Cardápio impresso: passe o mouse para ver inteiro">
            <img src="<?= BASE_URL ?>/views/img/cardapio-folha.jpg" alt="Cardápio impresso da A Fresh Tart com tarts, doces e bebidas">
        </div>

        <div class="container">
            <div class="text-end w-100 py-4">
                <h1 class="ft-titulo ft-hero-titulo">A Fresh Tart</h1>
                <p class="ft-subtitulo ft-hero-sub mb-0">Cardápio</p>
            </div>
        </div>
    </section>

    <div class="ft-onda" aria-hidden="true"></div>

    <section class="ft-secao-cardapio ft-azul">
        <div class="container">

            <nav class="ft-filtro d-flex flex-wrap gap-2 mb-4" aria-label="Filtrar por categoria">
                <span class="ft-filtro-marcador" aria-hidden="true"></span>
                <a href="<?= BASE_URL ?>/cardapio" data-categoria=""
                    class="btn ft-pilula <?= $categoriaAtual ? '' : 'active' ?>">Tudo</a>
                <?php foreach ($secoes as $secao): ?>
                    <?php $categoria = $secao['categoria']; ?>
                    <a href="<?= BASE_URL ?>/cardapio?categoria=<?= $categoria['id'] ?>" data-categoria="<?= $categoria['id'] ?>"
                        class="btn ft-pilula <?= $categoriaAtual == $categoria['id'] ? 'active' : '' ?>">
                        <?= htmlspecialchars($categoria['categoria']) ?>
                    </a>
                <?php endforeach; ?>
            </nav>

            <?php if (!$secoes): ?>
                <p class="ft-texto text-center my-5">Nenhum produto cadastrado ainda.</p>
            <?php endif; ?>

            <div class="ft-cardapio-trilho">
            <?php foreach ($secoes as $secao): ?>
                <?php
                $categoria = $secao['categoria'];
                $visivel = !$categoriaAtual || $categoriaAtual == $categoria['id'];
                ?>
                <section class="ft-cardapio-categoria <?= $visivel ? '' : 'd-none' ?>" data-categoria="<?= (int) $categoria['id'] ?>"
                    aria-labelledby="cat-<?= (int) $categoria['id'] ?>">
                    <h2 id="cat-<?= (int) $categoria['id'] ?>" class="ft-titulo ft-titulo-linha ft-cardapio-titulo">
                        <?= htmlspecialchars($categoria['categoria']) ?>
                    </h2>

                    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-4 g-4">
                        <?php foreach ($secao['produtos'] as $item): ?>
                            <div class="col ft-card-animado">
                                <div class="card h-100 ft-card-cardapio">
                                    <div class="card-body d-flex flex-column">
                                        <div class="ft-card-cardapio-foto mb-3">
                                            <?php if ($foto = Upload::url($item['imagem'])): ?>
                                                <img src="<?= $foto ?>" alt="<?= htmlspecialchars($item['produto']) ?>" class="img-fluid" loading="lazy">
                                            <?php else: ?>
                                                <span class="ft-foto-vazia">Foto em breve</span>
                                            <?php endif; ?>
                                        </div>

                                        <h3 class="card-title ft-titulo ft-card-cardapio-nome">
                                            <a href="<?= BASE_URL ?>/produto?id=<?= $item['id'] ?>" class="stretched-link"><?= htmlspecialchars($item['produto']) ?></a>
                                        </h3>

                                        <p class="card-text ft-card-cardapio-texto"><?= htmlspecialchars($item['descricao']) ?></p>
                                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mt-auto">
                                            <form method="post" action="<?= BASE_URL ?>/carrinho/adicionar" class="ft-form-adicionar">
                                                <input type="hidden" name="id" value="<?= $item['id'] ?>">
                                                <input type="hidden" name="voltar" value="<?= htmlspecialchars($_SERVER['REQUEST_URI']) ?>">
                                                <button type="submit" class="btn btn-sm ft-btn-adicionar" aria-label="Adicionar <?= htmlspecialchars($item['produto']) ?> ao carrinho">
                                                    <span class="ft-txt-adicionar"><i class="bi bi-bag-plus" aria-hidden="true"></i> Adicionar</span>
                                                    <span class="ft-txt-adicionado"><i class="bi bi-check-lg" aria-hidden="true"></i> Adicionado</span>
                                                </button>
                                            </form>
                                            <p class="ft-preco mb-0">R$ <?= number_format($item['valor'], 2, ',', '.') ?></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endforeach; ?>
            </div>
        </div>
    </section>

</main>

<script>
    (function () {
        var pilulas = document.querySelectorAll('.ft-pilula[data-categoria]');
        var secoes = document.querySelectorAll('.ft-cardapio-categoria');
        var cards = document.querySelectorAll('.ft-card-animado');

        var observador = null;
        var semMovimento = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        secoes.forEach(function (secao) {
            secao.querySelectorAll('.ft-card-animado').forEach(function (card, posicao) {
                card.style.setProperty('--ft-atraso', (posicao % 4) * 0.12 + 's');
            });
        });

        if ('IntersectionObserver' in window && !semMovimento) {
            document.querySelector('main').classList.add('ft-anima');

            observador = new IntersectionObserver(function (entradas) {
                entradas.forEach(function (entrada) {
                    if (entrada.isIntersecting) {
                        entrada.target.classList.add('ft-visivel');
                        observador.unobserve(entrada.target);
                    }
                });
            }, { threshold: 0.15 });

            cards.forEach(function (card) {
                observador.observe(card);
            });

            setTimeout(function () {
                if (cards.length && !document.querySelector('.ft-card-animado.ft-visivel')) {
                    document.querySelector('main').classList.remove('ft-anima');
                    observador.disconnect();
                    observador = null;
                }
            }, 1500);
        }

        var trilho = document.querySelector('.ft-cardapio-trilho');
        var marcador = document.querySelector('.ft-filtro-marcador');
        var listaPilulas = Array.prototype.slice.call(pilulas);
        var trocando = false;

        function moverMarcador() {
            var ativa = document.querySelector('.ft-pilula.active');
            if (!marcador || !ativa) {
                return;
            }
            marcador.style.width = ativa.offsetWidth + 'px';
            marcador.style.transform = 'translate(' + ativa.offsetLeft + 'px, ' + (ativa.offsetTop + ativa.offsetHeight + 4) + 'px)';
            marcador.classList.add('ft-filtro-marcador-ligado');
        }
        moverMarcador();
        window.addEventListener('resize', moverMarcador);

        function mostrarSecoes(id) {
            secoes.forEach(function (secao) {
                secao.classList.toggle('d-none', !(id === '' || secao.dataset.categoria === id));
            });
        }

        function filtrar(pilula) {
            var atual = document.querySelector('.ft-pilula.active');
            if (pilula === atual || trocando) {
                return;
            }

            pilulas.forEach(function (p) {
                p.classList.toggle('active', p === pilula);
            });
            moverMarcador();

            if (semMovimento || !trilho || !trilho.animate) {
                mostrarSecoes(pilula.dataset.categoria);
                return;
            }

            var lado = listaPilulas.indexOf(pilula) > listaPilulas.indexOf(atual) ? 1 : -1;
            trocando = true;

            var saida = trilho.animate([
                { transform: 'translateX(0)', opacity: 1 },
                { transform: 'translateX(' + (-lado * 80) + 'px)', opacity: 0 }
            ], { duration: 220, easing: 'ease-in', fill: 'forwards' });

            setTimeout(function () {
                saida.cancel();
                mostrarSecoes(pilula.dataset.categoria);

                trilho.querySelectorAll('.ft-cardapio-categoria:not(.d-none) .ft-card-animado').forEach(function (card) {
                    card.classList.add('ft-visivel');
                    card.style.setProperty('--ft-atraso', '0s');
                });

                var entrada = trilho.animate([
                    { transform: 'translateX(' + (lado * 80) + 'px)', opacity: 0 },
                    { transform: 'translateX(0)', opacity: 1 }
                ], { duration: 320, easing: 'ease-out' });

                setTimeout(function () {
                    entrada.finish();
                    trocando = false;
                }, 380);
            }, 220);
        }

        pilulas.forEach(function (pilula) {
            pilula.addEventListener('click', function (evento) {
                evento.preventDefault();
                filtrar(pilula);
                history.replaceState(null, '', pilula.href);
            });
        });
    })();
</script>

<?php
$rodapeClasse = 'ft-rodape-inicio';
include __DIR__ . '/../layout/footer.php';

