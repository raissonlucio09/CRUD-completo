create database Produtodb;

use Produtodb;

create table Produto (
	codigo int primary key auto_increment,
    produto varchar(30),
    preco_unitario float
);

insert into Produto (produto, preco_unitario) values
	('Arroz', 5),
    ('Feijão', 7),
    ('Óleo', 8),
    ('Macarrão', 4);

select * from Produto;

