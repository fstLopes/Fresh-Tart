    <footer id="contato" class="ft-rodape <?= $rodapeClasse ?? '' ?>">
        <div class="container">
            <div class="row gy-5 gx-lg-5">
                <div class="col-12 col-lg-4 ft-rodape-marca">
                    <a href="<?= BASE_URL ?>/" class="d-inline-block">
                        <img src="<?= BASE_URL ?>/views/img/logo.png" alt="A Fresh Tart Bakery" class="ft-rodape-logo">
                    </a>
                    <p class="ft-rodape-frase">Confeitaria artesanal feita com carinho, todos os dias.</p>
                    <a href="https://www.instagram.com/" target="_blank" rel="noopener" class="ft-rodape-social" aria-label="Instagram da Fresh Tart">
                        <i class="bi bi-instagram"></i>
                    </a>
                </div>

                <div class="col-6 col-lg-2">
                    <h6 class="ft-rodape-titulo"><i class="bi bi-house-heart"></i> Navegação</h6>
                    <ul class="ft-rodape-lista">
                        <li><a href="<?= BASE_URL ?>/">Início</a></li>
                        <li><a href="<?= BASE_URL ?>/#quem-sou">Quem sou</a></li>
                        <li><a href="<?= BASE_URL ?>/#destaques">Destaques</a></li>
                    </ul>
                </div>
                <div class="col-6 col-lg-2">
                    <h6 class="ft-rodape-titulo"><i class="bi bi-shop"></i> A loja</h6>
                    <ul class="ft-rodape-lista">
                        <li><a href="<?= BASE_URL ?>/cardapio">Cardápio</a></li>
                        <li><a href="<?= BASE_URL ?>/carrinho">Carrinho</a></li>
                        <li><a href="<?= BASE_URL ?>/avalie">Nos avalie</a></li>
                        <li><a href="<?= BASE_URL ?>/trabalhe-conosco">Trabalhe conosco</a></li>
                    </ul>
                </div>

                <div class="col-12 col-lg-4">
                    <h6 class="ft-rodape-titulo"><i class="bi bi-chat-heart"></i> Fale com a gente</h6>
                    <a href="mailto:contato@freshtart.com" class="ft-rodape-caixa">
                        <i class="bi bi-envelope"></i>
                        <span>
                            <small>Escreva para</small>
                            contato@freshtart.com
                        </span>
                    </a>
                    <a href="https://www.instagram.com/" target="_blank" rel="noopener" class="ft-rodape-caixa">
                        <i class="bi bi-instagram"></i>
                        <span>
                            <small>Siga no</small>
                            Instagram
                        </span>
                    </a>
                </div>
            </div>

            <div class="ft-rodape-base">
                <div class="d-flex align-items-center gap-3">
                    <span class="ft-rodape-selo"><i class="bi bi-info-lg"></i></span>
                    <span>Nossos doces podem conter glúten, leite, ovos e castanhas.</span>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <span>&copy; <?= date('Y') ?> A Fresh Tart. Todos os direitos reservados.</span>
                    <a href="<?= BASE_URL ?>/login" class="ft-link-admin">Área restrita</a>
                </div>
            </div>
        </div>
    </footer>

    <div class="toast-container position-fixed bottom-0 end-0 p-3">
        <div id="ftAvisoCarrinho" class="toast ft-aviso-carrinho" role="status" aria-live="polite" aria-atomic="true" data-bs-delay="3500">
            <div class="d-flex flex-wrap align-items-center gap-2 p-2">
                <i class="bi bi-bag-check ft-aviso-icone" aria-hidden="true"></i>
                <span class="ft-aviso-texto flex-grow-1"></span>
                <a href="<?= BASE_URL ?>/carrinho" class="btn btn-sm ft-btn-login">Ver carrinho</a>
                <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Fechar"></button>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

    <script src="<?= BASE_URL ?>/views/js/app.js"></script>
</body>

</html>
