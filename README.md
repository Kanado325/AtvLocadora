o projeto criado foi um site de Locadora de jogos, tendo um sistema simples de cadastro de usuario, jogo e locação de jogos
as regras de negocio utilizadas foram:

não é possivel realizar a locação de jogos cujo a quantidade disponivel é igual ou menor que 0;
não é possivel agendar um dia de devolução que seja anterior ao dia em que o jogo foi alugado;
Também foram utilizados parâmetros de validação e tratamento de entrada que impedem a injeção de código HTML durante
 o cadastro de usuários e jogos.

as ferramentas utilizadas foram o XAMPP juntamente com os modulos Apache e MySQL

Para utilização do projeto é necessario a tabela abaixo:

" create database locadora;

use locadora;

	CREATE TABLE `jogos` (
	  `id_jogo` int Auto_Increment primary key,
	  `titulo` varchar(100) NOT NULL,
	  `plataforma` varchar(50),
	  `copias_disponiveis` int
	)

	create table `clientes` (
	`id_cliente` int auto_increment primary key,
	`nome` varchar(50),
	`email` varchar(100),
	`telefone` int(20)
	)

	CREATE TABLE locacoes (
    id_locacao INT AUTO_INCREMENT PRIMARY KEY,
    id_cliente INT NOT NULL,
    id_jogo INT NOT NULL,
    data_locacao DATE,
    data_devolucao DATE,
    devolvido TINYINT(1) DEFAULT 1,

    FOREIGN KEY (id_cliente) REFERENCES clientes(id_cliente),
    FOREIGN KEY (id_jogo) REFERENCES jogos(id_jogo)
	); "