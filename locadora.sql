create database locadora;

use locadora;

CREATE TABLE `jogos` (
  `id_jogo` int Auto_Increment primary key,
  `titulo` varchar(100) NOT NULL,
  `plataforma` varchar(50),
  `copias_disponiveis` int
)


INSERT INTO jogos (titulo, plataforma, copias_disponiveis) VALUES
('God of War Ragnarok', 'PlayStation', 3),
('The Legend of Zelda: Breath of the Wild', 'Nintendo', 2),
('FIFA 25', 'PlayStation', 5);


create table `clientes` (
`id_cliente` int auto_increment primary key,
`nome` varchar(50),
`email` varchar(100),
`telefone` int(20)
)

INSERT INTO clientes (nome, email, telefone) VALUES
('João Silva', 'joao.silva@email.com', 11987654321),
('Maria Oliveira', 'maria.oliveira@email.com', 21976543210),
('Carlos Santos', 'carlos.santos@email.com', 31965432109);

	create table `locacoes` (
	`id_locacao` int auto_increment primary key,
	`data_locacao` date,
	`data_devolucao` date,
	`devolvido` tinyint(1) DEFAULT 1
	)
	
	ALTER TABLE locacoes
	ADD id_cliente INT NOT NULL,
	ADD id_jogo INT NOT NULL;

	ALTER TABLE locacoes
	ADD CONSTRAINT fk_locacao_cliente
	FOREIGN KEY (id_cliente)
	REFERENCES clientes(id_cliente);

	ALTER TABLE locacoes
	ADD CONSTRAINT fk_locacao_jogo
	FOREIGN KEY (id_jogo)
	REFERENCES jogos(id_jogo);

	INSERT INTO locacoes (data_locacao, data_devolucao, devolvido) VALUES
	('2026-07-01', '2026-07-05', 1),
	('2026-07-10', NULL, 0),
	('2026-07-12', '2026-07-15', 1);





