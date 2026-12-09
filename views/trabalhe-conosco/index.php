<?php
$tituloPagina = 'Trabalhe conosco | A Fresh Tart';
$dados = $dados ?? array_fill_keys(['nome', 'nascimento', 'endereco', 'telefone', 'documento', 'escolaridade', 'experiencia'], '');
?>
<?php include __DIR__ . '/../layout/header.php'; ?>

<main>
    <section class="ft-hero ft-hero-cardapio ft-hero-form">
        <div class="container">
            <div class="w-100 py-4">
                <h1 class="ft-titulo ft-hero-titulo">Trabalhe conosco</h1>
            </div>
        </div>
    </section>

    <div class="ft-onda" aria-hidden="true"></div>

    <section class="ft-secao-cardapio ft-azul">
        <div class="container">
            <h2 class="ft-subtitulo ft-form-titulo mb-1">Dados pessoais</h2>
            <p class="mb-4">Envie seus dados e aguarde nosso retorno.</p>

            <div class="ft-form">
                <?php include __DIR__ . '/../layout/flash.php'; ?>
            </div>

            <form class="ft-form" method="post" action="<?= BASE_URL ?>/trabalhe-conosco" enctype="multipart/form-data">
                <div class="mb-3">
                    <label for="tc-nome" class="form-label ft-rotulo">Nome completo</label>
                    <input type="text" id="tc-nome" name="nome" class="form-control ft-campo" placeholder="Ex.: Mariely Fátima"
                        required minlength="3" maxlength="120" value="<?= htmlspecialchars($dados['nome']) ?>">
                </div>
                <div class="mb-3">
                    <label for="tc-nascimento" class="form-label ft-rotulo">Data de nascimento</label>
                    <input type="date" id="tc-nascimento" name="nascimento" class="form-control ft-campo"
                        required value="<?= htmlspecialchars($dados['nascimento']) ?>">
                </div>
                <div class="mb-3">
                    <label for="tc-endereco" class="form-label ft-rotulo">Endereço</label>
                    <input type="text" id="tc-endereco" name="endereco" class="form-control ft-campo" placeholder="Ex.: Rua Azul, nº 01"
                        required maxlength="200" value="<?= htmlspecialchars($dados['endereco']) ?>">
                </div>
                <div class="mb-3">
                    <label for="tc-telefone" class="form-label ft-rotulo">Nº de telefone</label>
                    <input type="tel" id="tc-telefone" name="telefone" class="form-control ft-campo" placeholder="(34) 0000-0000"
                        required maxlength="20" value="<?= htmlspecialchars($dados['telefone']) ?>">
                </div>
                <div class="mb-3">
                    <label for="tc-documento" class="form-label ft-rotulo">Nº do documento</label>
                    <input type="text" id="tc-documento" name="documento" class="form-control ft-campo" placeholder="123.456.789-00"
                        required maxlength="30" value="<?= htmlspecialchars($dados['documento']) ?>">
                </div>
                <fieldset class="mb-3">
                    <legend class="form-label ft-rotulo">Escolaridade</legend>
                    <div class="d-flex flex-wrap gap-2">
                        <?php foreach (CurriculoController::ESCOLARIDADES as $i => $opcao): ?>
                            <input type="radio" class="btn-check" name="escolaridade" id="tc-escolaridade-<?= $i ?>"
                                value="<?= htmlspecialchars($opcao) ?>" autocomplete="off"
                                <?= $i === 0 ? 'required' : '' ?> <?= $dados['escolaridade'] === $opcao ? 'checked' : '' ?>>
                            <label class="btn ft-opcao" for="tc-escolaridade-<?= $i ?>"><?= htmlspecialchars($opcao) ?></label>
                        <?php endforeach; ?>
                    </div>
                </fieldset>
                <div class="mb-3">
                    <label for="tc-experiencia" class="form-label ft-rotulo">Experiência</label>
                    <textarea id="tc-experiencia" name="experiencia" rows="3" class="form-control ft-campo" placeholder="Já trabalhou antes? Em quê?"
                        maxlength="2000"><?= htmlspecialchars($dados['experiencia']) ?></textarea>
                </div>
                <div class="mb-4">
                    <label for="tc-curriculo" class="form-label ft-rotulo">Currículo (opcional)</label>
                    <input type="hidden" name="MAX_FILE_SIZE" value="<?= Upload::TAMANHO_MAXIMO_CURRICULO ?>">
                    <input type="file" id="tc-curriculo" name="curriculo" class="form-control ft-campo"
                        accept=".pdf,.doc,.docx,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document"
                        aria-describedby="tc-curriculo-ajuda">
                    <div id="tc-curriculo-ajuda" class="form-text">PDF, DOC ou DOCX, até 5 MB.</div>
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

