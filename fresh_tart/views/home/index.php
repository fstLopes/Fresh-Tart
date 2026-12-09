<?php include __DIR__ . '/../layout/header.php'; ?>

<div id="ftIntro" class="ft-intro" aria-hidden="true">
    <span class="ft-titulo ft-intro-titulo">A Fresh Tart</span>
    <span class="ft-intro-linha"></span>
    <span class="ft-subtitulo ft-intro-sub">Confeitaria</span>
</div>
<script>
    (function() {
        var intro = document.getElementById('ftIntro');

        var jaViu = false;
        try {
            jaViu = sessionStorage.getItem('ftIntroVista') === '1';
            sessionStorage.setItem('ftIntroVista', '1');
        } catch (erro) {
        }
        var menosMovimento = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        if (jaViu || menosMovimento) {
            intro.remove();
            return;
        }

        intro.classList.add('ft-intro-ativa');

        intro.addEventListener('animationend', function(evento) {
            if (evento.target === intro) {
                intro.remove();
            }
        });
        intro.addEventListener('click', function() {
            intro.remove();
        });
    })();
</script>

<main>
    <section class="ft-hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 py-4">
                    <h1 class="ft-titulo ft-hero-titulo">A Fresh Tart</h1>
                    <p class="ft-subtitulo ft-hero-sub mb-0">Confeitaria</p>
                </div>
                <div class="col-md-7 text-end">
                    <img src="<?= BASE_URL ?>/views/img/bolo.png" alt="Torta de chocolate" class="img-fluid ft-hero-bolo">
                </div>
            </div>
        </div>
    </section>

    <div class="ft-onda" aria-hidden="true"></div>

    <section id="quem-sou" class="ft-azul py-4">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-md-4 text-center">
                    <img src="<?= BASE_URL ?>/views/img/quem-sou.png" alt="A confeiteira da Fresh Tart" class="img-fluid ft-foto">
                </div>
                <div class="col-md-8">
                    <h2 class="ft-titulo ft-secao-titulo">Quem sou?</h2>
                    <p class="ft-texto">
                        Oi! Eu sou a Love, fundadora da Fresh Tart. A confeitaria nasceu da minha paixão 
                        por doces e pelo carinho que existe em cada detalhe da cozinha. Acredito que 
                        pequenos momentos podem se tornar especiais com um doce feito com amor. Por 
                        isso, preparo cada encomenda com dedicação, criatividade e muito cuidado, para 
                        levar um pouquinho de felicidade até você!
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section id="destaques" class="ft-estampa ft-home-cardapio">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-6">
                    <h2 class="ft-titulo ft-secao-titulo ft-titulo-linha">Conheça nosso cardápio</h2>
                    <p class="ft-texto">
                        Na Fresh Tart, acreditamos que todo mundo merece aproveitar um doce especial! 
                        Por isso, nosso cardápio reúne opções variadas, incluindo delícias tradicionais, 
                        veganas e proteicas, preparadas com carinho e atenção a cada detalhe. São sabores pensados 
                        para diferentes gostos e estilos de vida, sem deixar de lado o prazer de adoçar o dia!
                    </p>
                    <a href="<?= BASE_URL ?>/cardapio" class="btn ft-btn-cardapio mt-2">Ir para o cardápio</a>
                </div>
                <div class="col-lg-6">
                    <div class="ft-home-cardapio-fotos">
                        <img src="<?= BASE_URL ?>/views/img/home-refrigerante.png" alt="Garrafa de refrigerante" class="ft-home-refri">
                        <img src="<?= BASE_URL ?>/views/img/home-torta.png" alt="Tartelete vermelha" class="ft-home-torta">
                    </div>
                </div>
            </div>

            <?php if (!empty($destaques)): ?>
                <h3 class="ft-titulo ft-secao-titulo ft-titulo-linha mt-5">Destaques</h3>
                <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-4 g-4">
                    <?php foreach ($destaques as $item): ?>
                        <div class="col">
                            <div class="card h-100 ft-card-cardapio">
                                <div class="card-body d-flex flex-column">
                                    <div class="ft-card-cardapio-foto mb-3">
                                        <?php if ($foto = Upload::url($item['imagem'])): ?>
                                            <img src="<?= $foto ?>" alt="<?= htmlspecialchars($item['produto']) ?>" class="img-fluid" loading="lazy">
                                        <?php else: ?>
                                            <span class="ft-foto-vazia">Foto em breve</span>
                                        <?php endif; ?>
                                    </div>
                                    <h4 class="card-title ft-titulo ft-card-cardapio-nome">
                                        <a href="<?= BASE_URL ?>/produto?id=<?= $item['id'] ?>" class="stretched-link"><?= htmlspecialchars($item['produto']) ?></a>
                                    </h4>
                                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mt-auto">
                                        <span class="ft-subtitulo ft-card-cardapio-categoria"><?= htmlspecialchars($item['categoria'] ?? '') ?></span>
                                        <p class="ft-preco mb-0">R$ <?= number_format($item['valor'], 2, ',', '.') ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <section id="avaliacoes" class="ft-azul py-5">
        <div class="container">
            <h2 class="ft-subtitulo ft-secao-titulo ft-avaliacoes-titulo">Avaliações</h2>
            <p class="ft-avaliacoes-sub mb-4">Avalie sua experiência com o nosso estabelecimento</p>

            <?php if (!empty($avaliacoes)): ?>
                <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">
                    <?php foreach ($avaliacoes as $i => $avaliacao): ?>
                        <?php $nota = (int) $avaliacao['nota']; ?>
                        <div class="col ft-aval-item" style="--ordem: <?= $i ?>">
                            <div class="card h-100 border-0 ft-card-avaliacao">
                                <div class="card-body p-4">
                                    <div class="d-flex align-items-center gap-3 mb-4">
                                        <span class="ft-avatar" aria-hidden="true"><?= htmlspecialchars(mb_strtoupper(mb_substr($avaliacao['nome'], 0, 1))) ?></span>
                                        <div>
                                            <h3 class="ft-avaliacao-nome mb-0"><?= htmlspecialchars($avaliacao['nome']) ?></h3>
                                            <small class="ft-avaliacao-data"><?= date('d/m/Y', strtotime($avaliacao['criado_em'])) ?></small>
                                        </div>
                                    </div>
                                    <p class="ft-avaliacao-nota mb-4" aria-label="Nota <?= $nota ?> de 5">
                                        <?php for ($e = 1; $e <= 5; $e++): ?>
                                            <span class="ft-aval-estrela <?= $e <= $nota ? 'ft-aval-estrela-cheia' : '' ?>" style="--e: <?= $e ?>" aria-hidden="true">★</span>
                                        <?php endfor; ?>
                                        <span class="ft-aval-numero"><?= $nota ?>,0</span>
                                    </p>
                                    <p class="ft-avaliacao-texto mb-0"><?= nl2br(htmlspecialchars($avaliacao['texto'])) ?></p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="ft-card-avaliacao ft-aval-vazio ft-aval-item text-center p-5">
                    <p class="ft-avaliacao-nome mb-2">Ainda não há avaliações</p>
                    <p class="mb-0">Seja a primeira pessoa a contar como foi!</p>
                </div>
            <?php endif; ?>

            <div class="text-center mt-5">
                <a href="<?= BASE_URL ?>/avalie" class="btn ft-btn-avalie">Avalie</a>
            </div>
        </div>
    </section>

    <script>
        (function() {
            var secao = document.getElementById('avaliacoes');
            var semMovimento = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            if (!secao || semMovimento || !('IntersectionObserver' in window)) {
                return;
            }

            secao.classList.add('ft-aval-anima');

            var observador = new IntersectionObserver(function(entradas) {
                entradas.forEach(function(entrada) {
                    if (entrada.isIntersecting) {
                        secao.classList.add('ft-aval-visivel');
                        observador.disconnect();
                    }
                });
            }, {
                threshold: 0.2
            });

            observador.observe(secao);
        })();
    </script>

</main>

<?php
$rodapeClasse = 'ft-rodape-inicio';
include __DIR__ . '/../layout/footer.php';
?>