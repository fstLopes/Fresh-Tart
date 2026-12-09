<?php

session_start();

define('BASE_URL', rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\'));

spl_autoload_register(function ($class_name) {
    foreach (['controllers', 'controllers/core', 'models'] as $pasta) {
        $arquivo = __DIR__ . '/' . $pasta . '/' . $class_name . '.php';
        if (file_exists($arquivo)) {
            require_once $arquivo;
            return;
        }
    }
});

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

$basePath = BASE_URL;
if ($basePath !== '' && ($uri === $basePath || str_starts_with($uri, $basePath . '/'))) {
    $uri = substr($uri, strlen($basePath));
}
if (empty($uri)) {
    $uri = '/';
}

$rotas = [
    '/login'          => ['controller' => 'AuthController',    'metodo' => 'login'],
    '/logout'         => ['controller' => 'AuthController',    'metodo' => 'logout'],

    '/'               => ['controller' => 'SiteController',    'metodo' => 'index'],
    '/cardapio'       => ['controller' => 'SiteController',    'metodo' => 'cardapio'],
    '/produto'        => ['controller' => 'SiteController',    'metodo' => 'produto'],
    '/trabalhe-conosco' => ['controller' => 'CurriculoController', 'metodo' => 'trabalheConosco'],
    '/avalie'         => ['controller' => 'AvaliacaoController', 'metodo' => 'avalie'],

    '/carrinho'            => ['controller' => 'CarrinhoController', 'metodo' => 'index'],
    '/carrinho/adicionar'  => ['controller' => 'CarrinhoController', 'metodo' => 'adicionar'],
    '/carrinho/atualizar'  => ['controller' => 'CarrinhoController', 'metodo' => 'atualizar'],
    '/carrinho/remover'    => ['controller' => 'CarrinhoController', 'metodo' => 'remover'],
    '/carrinho/finalizar'  => ['controller' => 'CarrinhoController', 'metodo' => 'finalizar'],
    '/carrinho/confirmado' => ['controller' => 'CarrinhoController', 'metodo' => 'confirmado'],

    '/painel'         => ['controller' => 'HomeController',    'metodo' => 'index'],
    '/usuarios'         => ['controller' => 'UsuarioController',    'metodo' => 'index'],
    '/usuarios/adicionar'         => ['controller' => 'UsuarioController',    'metodo' => 'adicionar'],
    '/usuarios/editar'         => ['controller' => 'UsuarioController',    'metodo' => 'editar'],
    '/usuarios/excluir'         => ['controller' => 'UsuarioController',    'metodo' => 'excluir'],
    '/categorias'         => ['controller' => 'CategoriaController',    'metodo' => 'index'],
    '/categorias/adicionar'         => ['controller' => 'CategoriaController',    'metodo' => 'adicionar'],
    '/categorias/editar'         => ['controller' => 'CategoriaController',    'metodo' => 'editar'],
    '/categorias/excluir'         => ['controller' => 'CategoriaController',    'metodo' => 'excluir'],
    '/produtos'         => ['controller' => 'ProdutoController',    'metodo' => 'index'],
    '/produtos/adicionar'         => ['controller' => 'ProdutoController',    'metodo' => 'adicionar'],
    '/produtos/editar'         => ['controller' => 'ProdutoController',    'metodo' => 'editar'],
    '/produtos/excluir'         => ['controller' => 'ProdutoController',    'metodo' => 'excluir'],

    '/avaliacoes'          => ['controller' => 'AvaliacaoController', 'metodo' => 'index'],
    '/avaliacoes/excluir'  => ['controller' => 'AvaliacaoController', 'metodo' => 'excluir'],
    '/curriculos'          => ['controller' => 'CurriculoController', 'metodo' => 'index'],
    '/curriculos/ver'      => ['controller' => 'CurriculoController', 'metodo' => 'ver'],
    '/curriculos/status'   => ['controller' => 'CurriculoController', 'metodo' => 'status'],
    '/curriculos/baixar'   => ['controller' => 'CurriculoController', 'metodo' => 'baixar'],
    '/curriculos/excluir'  => ['controller' => 'CurriculoController', 'metodo' => 'excluir'],

];

$rotasPublicas = ['/', '/cardapio', '/produto', '/trabalhe-conosco', '/avalie', '/login',
    '/carrinho', '/carrinho/adicionar', '/carrinho/atualizar', '/carrinho/remover', '/carrinho/finalizar', '/carrinho/confirmado'];

if (array_key_exists($uri, $rotas)) {
    if (!in_array($uri, $rotasPublicas)) {
        Auth::exigirLogin();
    }

    $controllerName = $rotas[$uri]['controller'];
    $metodo = $rotas[$uri]['metodo'];

    $controller = new $controllerName();
    $controller->$metodo();
} else {
    http_response_code(404);
    require __DIR__ . '/views/404.php';
}
