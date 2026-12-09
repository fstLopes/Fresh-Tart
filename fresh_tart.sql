
CREATE DATABASE IF NOT EXISTS fresh_tart_db DEFAULT CHARACTER SET utf8mb4;
USE fresh_tart_db;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT IGNORE INTO usuarios (nome, email, senha) VALUES
('Admin', 'admin@freshtart.com', '$2y$10$LEXF.kgV3YIWbSjyeG4Ze.ZfbNCYzN9C2xmGCS/XYDykQAuoJoVfG');

CREATE TABLE IF NOT EXISTS categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    categoria VARCHAR(80) NOT NULL,
    descricao TEXT
);

CREATE TABLE IF NOT EXISTS produtos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    produto VARCHAR(100) NOT NULL,
    valor DECIMAL(10,2) NOT NULL,
    descricao TEXT,
    categoria_id INT NULL,
    imagem VARCHAR(255) NULL,
    FOREIGN KEY (categoria_id) REFERENCES categorias(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS avaliacoes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(80) NOT NULL,
    nota TINYINT NOT NULL,
    texto TEXT NOT NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS curriculos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(120) NOT NULL,
    nascimento DATE NOT NULL,
    endereco VARCHAR(200) NOT NULL,
    telefone VARCHAR(20) NOT NULL,
    documento VARCHAR(30) NOT NULL,
    escolaridade VARCHAR(100) NOT NULL,
    experiencia TEXT NULL,
    arquivo VARCHAR(255) NULL,
    arquivo_original VARCHAR(255) NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'Novo',
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

ALTER TABLE curriculos ADD COLUMN IF NOT EXISTS status VARCHAR(20) NOT NULL DEFAULT 'Novo' AFTER arquivo_original;


INSERT IGNORE INTO categorias (id, categoria, descricao) VALUES
(1, 'Tortas', 'Tortas inteiras para festas e encomendas'),
(2, 'Doces', 'Docinhos para o dia a dia'),
(3, 'Veganos', 'Doces sem ingredientes de origem animal');

UPDATE categorias SET categoria = 'Tortas', descricao = 'Tortas inteiras para festas e encomendas'
WHERE id = 1 AND categoria = 'Tortas decoradas';
UPDATE categorias SET categoria = 'Veganos', descricao = 'Doces sem ingredientes de origem animal'
WHERE id = 3 AND categoria = 'Sobremesas';

INSERT INTO categorias (categoria, descricao)
SELECT novas.categoria, novas.descricao
FROM (
    SELECT 'Bebidas' AS categoria, 'Bebidas para acompanhar os doces' AS descricao
    UNION ALL SELECT 'Bolos', 'Bolos inteiros e de festa'
    UNION ALL SELECT 'Proteicos', 'Bebidas e lanches com mais proteína'
) AS novas
WHERE NOT EXISTS (SELECT 1 FROM categorias c WHERE c.categoria = novas.categoria);

INSERT IGNORE INTO produtos (id, produto, valor, descricao, categoria_id, imagem) VALUES
(1, 'Torta de Frutas Vermelhas', 89.90, 'Uma deliciosa torta de massa macia e leve, coberta com um delicado creme rosado, chantilly e framboesas frescas. Uma combinação perfeita de sabores suaves e levemente azedinhos.', 1, 'torta-frutas-vermelhas-rosa.png'),
(2, 'Torta de Morango com Creme', 84.90, 'Uma irresistível torta feita com camadas de massa fofinha, creme branco aveludado e morangos frescos. Uma sobremesa clássica, leve e cheia de sabor.', 1, 'tartelete-morango.png'),
(4, 'Donut de Chocolate', 9.50, 'Uma irresistível rosquinha de massa fofinha, coberta com uma generosa camada de chocolate cremoso e granulados coloridos. A escolha perfeita para quem não dispensa um bom chocolate!', 2, 'donut.png'),
(5, 'Cupcake de Baunilha com Cereja', 8.00, 'Um bolinho fofinho de baunilha, coberto com uma generosa camada de creme suave e decorado com confeitos coloridos e uma cereja no topo. Pequeno no tamanho, enorme no sabor!', 2, 'cupcake-cereja.png'),
(8, 'Macaron Vegano de Morango', 4.50, 'Uma delicada sobremesa de origem francesa, com casquinhas crocantes por fora e macias por dentro, recheadas com um cremoso sabor de morango. Uma combinação suave, leve e totalmente vegana!', 3, 'macarons.png');

UPDATE produtos SET produto = 'Torta de Frutas Vermelhas', descricao = 'Uma deliciosa torta de massa macia e leve, coberta com um delicado creme rosado, chantilly e framboesas frescas. Uma combinação perfeita de sabores suaves e levemente azedinhos.', imagem = 'torta-frutas-vermelhas-rosa.png'
WHERE id = 1 AND produto = 'Torta de frutas vermelhas' AND imagem = 'torta-frutas-vermelhas.png';
UPDATE produtos SET produto = 'Torta de Morango com Creme', valor = 84.90, descricao = 'Uma irresistível torta feita com camadas de massa fofinha, creme branco aveludado e morangos frescos. Uma sobremesa clássica, leve e cheia de sabor.'
WHERE id = 2 AND produto = 'Tartelete de morango';
UPDATE produtos SET produto = 'Donut de Chocolate', descricao = 'Uma irresistível rosquinha de massa fofinha, coberta com uma generosa camada de chocolate cremoso e granulados coloridos. A escolha perfeita para quem não dispensa um bom chocolate!'
WHERE id = 4 AND produto = 'Donut';
UPDATE produtos SET produto = 'Cupcake de Baunilha com Cereja', descricao = 'Um bolinho fofinho de baunilha, coberto com uma generosa camada de creme suave e decorado com confeitos coloridos e uma cereja no topo. Pequeno no tamanho, enorme no sabor!'
WHERE id = 5 AND produto = 'Cupcake de cereja';
UPDATE produtos SET produto = 'Macaron Vegano de Morango', descricao = 'Uma delicada sobremesa de origem francesa, com casquinhas crocantes por fora e macias por dentro, recheadas com um cremoso sabor de morango. Uma combinação suave, leve e totalmente vegana!'
WHERE id = 8 AND produto = 'Macarons';

INSERT INTO produtos (produto, valor, descricao, categoria_id, imagem)
SELECT novos.produto, novos.valor, novos.descricao,
       (SELECT id FROM categorias c WHERE c.categoria = novos.categoria ORDER BY id LIMIT 1),
       novos.imagem
FROM (
    SELECT 'Torta de Chocolate' AS produto, 89.90 AS valor, 'Para os amantes de chocolate! Uma torta com massa intensa de chocolate, recheio cremoso e cobertura generosa, finalizada com detalhes de chocolate e cerejas.' AS descricao, 'Tortas' AS categoria, 'torta-chocolate.png' AS imagem
    UNION ALL SELECT 'Copo Oreo com Doce de Leite', 18.00, 'Uma sobremesa em camadas que combina biscoitos Oreo triturados, creme suave de baunilha e doce de leite. Finalizada com chantilly, calda de caramelo e um delicioso biscoito Oreo.', 'Tortas', 'copo-oreo.png'
    UNION ALL SELECT 'Red Velvet com Chantilly', 95.00, 'Um clássico irresistível! Bolo de massa vermelha aveludada, intercalado com camadas de creme branco suave e finalizado com chantilly e pequenos detalhes de morango. Uma combinação elegante e deliciosa.', 'Bolos', 'red-velvet.png'
    UNION ALL SELECT 'Bolo de Frutas Vermelhas', 92.00, 'Uma sobremesa leve e sofisticada, feita com camadas de massa fofinha e creme branco, coberta com uma seleção de frutas vermelhas frescas. Perfeito para quem aprecia sabores delicados e levemente cítricos.', 'Bolos', 'torta-frutas-vermelhas.png'
    UNION ALL SELECT 'Bolo Trufado de Chocolate com Ninho', 99.90, 'Uma combinação irresistível de camadas de massa de chocolate e recheio cremoso de baunilha, intercaladas com generosas camadas de chocolate. Finalizado com delicados docinhos de chocolate, é a escolha perfeita para os apaixonados por doces.', 'Bolos', 'bolo-trufado.png'
    UNION ALL SELECT 'Pudim de Leite Condensado', 12.00, 'Um clássico que nunca sai de moda! Pudim de textura macia e cremosa, preparado com leite condensado e finalizado com uma generosa camada de calda de caramelo dourada. Simplesmente irresistível!', 'Doces', 'pudim.png'
    UNION ALL SELECT 'Donut de Morango', 9.50, 'Uma deliciosa rosquinha de massa macia, coberta com uma camada de glacê sabor morango e finalizada com granulados coloridos. Uma opção divertida e cheia de doçura!', 'Doces', 'donut-morango.png'
    UNION ALL SELECT 'Bolo Vegano de Laranja', 79.90, 'Um bolo fofinho e aromático, preparado sem ingredientes de origem animal, com um delicioso sabor cítrico de laranja. Finalizado com chantilly vegetal, fatias de laranja frescas e folhas de hortelã, é uma opção leve e irresistível.', 'Veganos', 'bolo-vegano-laranja.png'
    UNION ALL SELECT 'Brownie Vegano de Chocolate', 10.00, 'Para os apaixonados por chocolate! Um brownie de textura densa e úmida, com uma casquinha crocante por cima e um interior intensamente chocolatudo. Uma sobremesa deliciosa, preparada sem ingredientes de origem animal.', 'Veganos', 'brownie-vegano.png'
    UNION ALL SELECT 'Smoothie Proteico de Morango', 16.00, 'Uma bebida cremosa e refrescante, com delicioso sabor de morango e uma textura suave. Finalizada com morangos frescos e um toque especial de banana, é uma opção proteica perfeita para quem busca unir sabor, energia e praticidade.', 'Proteicos', 'smoothie-morango.png'
    UNION ALL SELECT 'Shake Proteico de Banana com Canela', 16.00, 'Uma combinação deliciosa de banana com canela, resultando em uma bebida cremosa, nutritiva e cheia de sabor. Finalizada com fatias de banana e um toque de canela em pó, é uma excelente opção proteica para complementar sua rotina.', 'Proteicos', 'shake-banana.png'
    UNION ALL SELECT 'Limonada', 9.00, 'Limonada natural com hortelã e gelo.', 'Bebidas', 'limonada.png'
    UNION ALL SELECT 'Água mineral', 4.00, 'Água mineral sem gás, garrafa de 500 ml.', 'Bebidas', 'agua.png'
    UNION ALL SELECT 'Suco Del Valle uva', 6.50, 'Suco de uva Del Valle, lata de 290 ml.', 'Bebidas', 'del-valle.png'
    UNION ALL SELECT 'Café preto', 5.00, 'Café coado na hora, servido na xícara.', 'Bebidas', 'cafe.png'
) AS novos
WHERE NOT EXISTS (SELECT 1 FROM produtos p WHERE p.produto = novos.produto);

UPDATE produtos SET imagem = 'copo-oreo.png' WHERE produto = 'Copo Oreo com Doce de Leite' AND imagem IS NULL;
UPDATE produtos SET imagem = 'bolo-vegano-laranja.png' WHERE produto = 'Bolo Vegano de Laranja' AND imagem IS NULL;
UPDATE produtos SET imagem = 'brownie-vegano.png' WHERE produto = 'Brownie Vegano de Chocolate' AND imagem IS NULL;
UPDATE produtos SET imagem = 'smoothie-morango.png' WHERE produto = 'Smoothie Proteico de Morango' AND imagem IS NULL;
UPDATE produtos SET imagem = 'shake-banana.png' WHERE produto = 'Shake Proteico de Banana com Canela' AND imagem IS NULL;
