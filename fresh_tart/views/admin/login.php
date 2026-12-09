<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | A Fresh Tart Bakery</title>
    <link rel="icon" type="image/png" href="<?= BASE_URL ?>/views/img/favicon.png">
    <link rel="apple-touch-icon" href="<?= BASE_URL ?>/views/img/apple-touch-icon.png">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Josefin+Sans:wght@400;600&family=Libre+Baskerville:wght@700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="<?= BASE_URL ?>/views/css/login.css">
</head>

<body>
    <main class="container min-vh-100 d-flex align-items-center py-3 py-md-5">
        <div class="row w-100 align-items-center g-3 g-md-4 g-lg-5 mx-0">

            <div class="col-lg-6 ft-login-intro">
                <h1 class="ft-titulo display-5 mb-2 mb-lg-5">Bem vindo à página de login!</h1>
                <p class="ft-texto fs-5 mb-2 mb-lg-4">Crie uma conta e aproveite ainda mais nossas sobremesas incríveis!</p>

                <button type="button" class="btn btn-ft btn-lg px-4" data-bs-toggle="modal" data-bs-target="#modalConta">
                    Não tenho uma conta
                </button>
            </div>

            <div class="col-lg-5 offset-lg-1">
                <div class="ft-card p-4 p-md-5">

                    <div class="text-center">
                        <img src="<?= BASE_URL ?>/views/img/logo.png" alt="A Fresh Tart Bakery" class="ft-logo">
                    </div>

                    <hr class="ft-linha my-4">

                    <?php include __DIR__ . '/../layout/flash.php'; ?>

                    <form action="<?= BASE_URL ?>/login" method="POST">
                        <div class="mb-3">
                            <label for="email" class="visually-hidden">E-mail</label>
                            <input type="email" id="email" name="email" class="form-control form-control-lg"
                                placeholder="Email" required
                                value="<?= htmlspecialchars($email) ?>">
                        </div>

                        <div class="mb-4">
                            <label for="senha" class="visually-hidden">Senha</label>
                            <input type="password" id="senha" name="senha" class="form-control form-control-lg"
                                placeholder="Senha" required>
                        </div>

                        <div class="text-center">
                            <button type="submit" class="btn btn-ft btn-lg px-5">Entrar</button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </main>

    <div class="modal fade" id="modalConta" tabindex="-1" aria-labelledby="modalContaTitulo" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalContaTitulo">Quer uma conta?</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                </div>
                <div class="modal-body">
                    As contas do painel são criadas pela administração da Fresh Tart.
                    Fale com um administrador para receber seu acesso.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-ft" data-bs-dismiss="modal">Entendi</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>
