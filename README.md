# A Fresh Tart: Confeitaria

Trabalho prático de Laboratório de Programação 3 (3º ano, Técnico em Informática Integrado, IFTM).

## Tema

Site de confeitaria **A Fresh Tart**: tortas, bolos, doces, opções veganas e proteicas e bebidas.

## Integrantes do grupo

- Miguel
- Mariely
- João Gabriel
- Talita

## Descrição

Sistema web em PHP com Orientação a Objetos (padrão MVC, PDO e MySQL, Bootstrap 5) dividido em duas partes que usam o mesmo banco de dados.

**Área administrativa (restrita, `/painel`)**

- Login com e-mail e senha; senhas guardadas com `password_hash()` e conferidas com `password_verify()`.
- Todas as páginas do painel exigem login (sem sessão, o usuário é enviado para `/login`). A sessão expira após 30 minutos sem uso.
- Logout que destrói a sessão.
- Mensagens de feedback (login inválido, sessão expirada, cadastro feito, exclusão etc.).
- CRUD de usuários, categorias e produtos, com upload de imagem do produto e relacionamento produto → categoria (chave estrangeira).
- Listagem das avaliações e dos currículos enviados pelo site.

**Site público (aberto)**

- Página inicial com apresentação da confeitaria, destaques de produtos cadastrados e últimas avaliações.
- Cardápio com todos os produtos do banco (foto, nome, descrição, categoria e preço) e filtro por categoria.
- Página de detalhes de cada produto (`/produto?id=N`).
- Carrinho guardado na sessão, formulário "Nos avalie" e "Trabalhe conosco".
- Menu no topo, rodapé com navegação e link discreto "Área restrita" para o painel.

## Estrutura de pastas

```
fresh_tart/
├── config/        conexão com o banco (Database.php)
├── controllers/   controladores (Auth, Site, Produto, Categoria, Usuario...)
│   └── core/      classes de apoio (Auth, Flash, Upload, Carrinho)
├── models/        acesso ao banco (Produto, Categoria, Usuario...)
│   └── storage/   currículos enviados, com acesso direto bloqueado
├── views/
│   ├── admin/     painel, login, menu e cadastros
│   ├── home/      página inicial do site
│   ├── produtos/  cardápio e detalhe do produto
│   ├── carrinho/, avalie/, trabalhe-conosco/
│   ├── layout/    cabeçalho e rodapé públicos e mensagens compartilhadas
│   └── css/, js/, img/ (fotos do catálogo em img/produtos/)
├── fresh_tart.sql  estrutura do banco e dados de exemplo
└── index.php      roteador: todas as URLs passam por aqui
```

## Instalação

1. Instale o [XAMPP](https://www.apachefriends.org/) e inicie o **Apache** e o **MySQL** no painel do XAMPP.
2. Copie a pasta `fresh_tart` para `C:\xampp\htdocs\` (o caminho final deve ser `C:\xampp\htdocs\fresh_tart`).
3. Abra o phpMyAdmin em <http://localhost/phpmyadmin>, vá na aba **Importar** (ou **SQL**) e rode o arquivo `fresh_tart.sql`. Ele cria o banco `fresh_tart_db`, as tabelas, o usuário administrador e os produtos de exemplo.
4. Se o MySQL do seu XAMPP tiver senha, ajuste usuário e senha em `config/Database.php` (o padrão é `root` sem senha).
5. Acesse o site em <http://localhost/fresh_tart/>.
6. Acesse o painel em <http://localhost/fresh_tart/login> (ou pelo link "Área restrita" no rodapé).

Para atualizar uma instalação anterior, faça uma cópia do banco e dos arquivos. Se as fotos ainda estiverem em `uploads/`, copie-as para `views/img/produtos/`. Copie os currículos da antiga pasta `storage/curriculos/` para `models/storage/curriculos/`. O banco continua usando os mesmos nomes de arquivo.

O módulo `mod_rewrite` do Apache precisa estar ativo (já vem ativo no XAMPP), porque o arquivo `.htaccess` manda todas as URLs para o `index.php`.

## Credenciais de teste

| Campo  | Valor                 |
|--------|-----------------------|
| E-mail | `admin@freshtart.com` |
| Senha  | `admin123`            |

Novos usuários podem ser cadastrados no painel, em **Usuários → Novo usuário**.
