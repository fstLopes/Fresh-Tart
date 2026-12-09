<?php
$tituloPagina = 'Nos avalie | A Fresh Tart';
$dados = $dados ?? ['nome' => '', 'nota' => '', 'texto' => ''];
?>
<?php include __DIR__ . '/../layout/header.php'; ?>

<main>
    <section class="ft-hero ft-hero-cardapio ft-hero-form">
        <div class="container">
            <div class="w-100 py-4">
                <h1 class="ft-titulo ft-hero-titulo">Nos avalie</h1>
            </div>
        </div>
    </section>

    <div class="ft-onda" aria-hidden="true"></div>

    <section class="ft-secao-cardapio ft-azul">
        <div class="container">
            <div class="ft-form">
                <?php include __DIR__ . '/../layout/flash.php'; ?>
            </div>

            <form class="ft-form" method="post" action="<?= BASE_URL ?>/avalie">
                <div class="mb-3">
                    <label for="av-nome" class="form-label ft-rotulo">Nome: como você quer aparecer na avaliação?</label>
                    <input type="text" id="av-nome" name="nome" class="form-control ft-campo" placeholder="Ex.: Mariely Fátima"
                        required minlength="2" maxlength="80" value="<?= htmlspecialchars($dados['nome']) ?>">
                </div>
                <div class="mb-3">
                    <fieldset>
                        <legend class="form-label ft-rotulo">Nota</legend>
                        <div class="ft-estrelas">
                            <?php for ($n = 1; $n <= 5; $n++): ?>
                                <input type="radio" class="ft-estrela-input" name="nota" id="av-nota-<?= $n ?>" value="<?= $n ?>"
                                    <?= $n === 1 ? 'required' : '' ?> <?= (int) $dados['nota'] === $n ? 'checked' : '' ?>>
                                <label class="ft-estrela" for="av-nota-<?= $n ?>" style="--i: <?= $n ?>"
                                    title="<?= $n ?> de 5">
                                <svg viewBox="0 0 512 512" aria-hidden="true" focusable="false">
                                    <path class="ft-estrela-c1" d="M8 205 L174 186 L256 12 L256 270 Z M256 270 L101 476 L256 395 Z"/>
                                    <path class="ft-estrela-c2" d="M256 12 L338 186 L504 205 L256 270 Z M8 205 L256 270 L101 476 L128 302 Z M256 270 L256 395 L411 476 Z"/>
                                    <path class="ft-estrela-c3" d="M504 205 L256 270 L411 476 L384 302 Z"/>
                                </svg>
                                    <span class="ft-estrela-num"><?= $n ?></span>
                                    <span class="visually-hidden"><?= $n === 1 ? 'estrela' : 'estrelas' ?></span>
                                </label>
                            <?php endfor; ?>
                        </div>
                    </fieldset>
                </div>
                <div class="mb-4">
                    <label for="av-texto" class="form-label ft-rotulo">Avaliação</label>
                    <textarea id="av-texto" name="texto" rows="4" class="form-control ft-campo" placeholder="Conte como foi a sua experiência."
                        required minlength="5" maxlength="1000"><?= htmlspecialchars($dados['texto']) ?></textarea>
                </div>

                <div class="text-center">
                    <button type="submit" class="btn ft-btn-login px-5">Enviar</button>
                </div>
            </form>
        </div>
    </section>

</main>

<?php
$rodapeClasse = 'ft-rodape-inicio';
include __DIR__ . '/../layout/footer.php';

