<?php

class Upload
{
    const PASTA = __DIR__ . '/../../views/img/produtos/';
    const TAMANHO_MAXIMO = 50 * 1024 * 1024;

    const TIPOS = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
        'image/gif'  => 'gif',
    ];

    public static $erro = '';

    public static function imagem(string $campo)
    {
        self::$erro = '';
        $arquivo = $_FILES[$campo] ?? null;

        if (!$arquivo || $arquivo['error'] === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if ($arquivo['error'] !== UPLOAD_ERR_OK) {
            self::$erro = 'Não foi possível enviar a foto. Tente de novo.';
            return false;
        }

        if ($arquivo['size'] > self::TAMANHO_MAXIMO) {
            self::$erro = 'A foto pode ter no máximo 50 MB.';
            return false;
        }

        $info = @getimagesize($arquivo['tmp_name']);
        if ($info === false || !isset(self::TIPOS[$info['mime']])) {
            self::$erro = 'Envie uma imagem JPG, PNG, WEBP ou GIF.';
            return false;
        }

        if (!is_dir(self::PASTA)) {
            mkdir(self::PASTA, 0775, true);
        }

        $nome = 'produto_' . bin2hex(random_bytes(8)) . '.' . self::TIPOS[$info['mime']];

        if (!move_uploaded_file($arquivo['tmp_name'], self::PASTA . $nome)) {
            self::$erro = 'Não foi possível salvar a foto no servidor.';
            return false;
        }

        return $nome;
    }

    const PASTA_CURRICULOS = __DIR__ . '/../../models/storage/curriculos/';
    const TAMANHO_MAXIMO_CURRICULO = 5 * 1024 * 1024;

    const TIPOS_CURRICULO = [
        'pdf'  => "%PDF-",
        'doc'  => "\xD0\xCF\x11\xE0\xA1\xB1\x1A\xE1",
        'docx' => "PK\x03\x04",
    ];

    public static function documento(string $campo)
    {
        self::$erro = '';
        $arquivo = $_FILES[$campo] ?? null;

        if (!$arquivo || $arquivo['error'] === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if (in_array($arquivo['error'], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE])
            || $arquivo['size'] > self::TAMANHO_MAXIMO_CURRICULO) {
            self::$erro = 'O currículo pode ter no máximo 5 MB.';
            return false;
        }

        if ($arquivo['error'] !== UPLOAD_ERR_OK) {
            self::$erro = 'Não foi possível enviar o currículo. Tente de novo.';
            return false;
        }

        $extensao = strtolower(pathinfo($arquivo['name'], PATHINFO_EXTENSION));
        $assinatura = self::TIPOS_CURRICULO[$extensao] ?? null;
        $inicio = $assinatura ? file_get_contents($arquivo['tmp_name'], false, null, 0, strlen($assinatura)) : '';

        if (!$assinatura || $inicio !== $assinatura) {
            self::$erro = 'Envie o currículo em PDF, DOC ou DOCX.';
            return false;
        }

        if (!is_dir(self::PASTA_CURRICULOS)) {
            mkdir(self::PASTA_CURRICULOS, 0775, true);
        }

        $nome = 'curriculo_' . bin2hex(random_bytes(8)) . '.' . $extensao;

        if (!move_uploaded_file($arquivo['tmp_name'], self::PASTA_CURRICULOS . $nome)) {
            self::$erro = 'Não foi possível salvar o currículo no servidor.';
            return false;
        }

        return $nome;
    }

    public static function apagarCurriculo(?string $nome): void
    {
        if ($nome && is_file(self::PASTA_CURRICULOS . basename($nome))) {
            unlink(self::PASTA_CURRICULOS . basename($nome));
        }
    }

    public static function apagar(?string $nome): void
    {
        if ($nome && is_file(self::PASTA . basename($nome))) {
            unlink(self::PASTA . basename($nome));
        }
    }

    public static function url(?string $nome): ?string
    {
        if ($nome && is_file(self::PASTA . basename($nome))) {
            return BASE_URL . '/views/img/produtos/' . rawurlencode(basename($nome));
        }
        return null;
    }
}
