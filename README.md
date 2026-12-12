# CRUD de Produtos

Projeto de um **CRUD completo de produtos** desenvolvido em **PHP**, rodando localmente com **XAMPP (Apache + MySQL)**, código editado no **VS Code** e banco de dados gerenciado pelo **MySQL Workbench**.

Autor: **Raisson Lúcio da Silva**


## O que o sistema faz

- **Cadastrar** um novo produto (nome e preço unitário)
- **Listar** todos os produtos cadastrados em uma tabela
- **Alterar** os dados de um produto existente
- **Excluir** um produto

## Tecnologias utilizadas

### Back-end

- **PHP** — linguagem principal do sistema
- **PDO** — conexão do PHP com o banco de dados MySQL
- **MySQL** — banco de dados `produtodb`, com a tabela `Produto`
- Arquitetura **MVC** (Model, View e Controller):
  - `model/` — conexão com o banco (`Conexao.php`) e regras de acesso aos dados (`Produto.php`)
  - `controller/` — controle das ações do sistema (`ProdutoController.php`)
  - `view/` — telas do sistema
  - `index.php` — rota principal, que recebe a ação e chama o controller

### Front-end

- **HTML** — estrutura das páginas
- **CSS** — estilização das telas

### Ferramentas

- **XAMPP** — servidor local (Apache e MySQL)
- **VS Code** — editor de código
- **MySQL Workbench** — criação e consulta do banco de dados

## Como rodar o projeto na sua máquina

### Instale o XAMPP

Baixe e instale o XAMPP
Depois abra o painel de controle do XAMPP e clique em **Start** no **Apache** e no **MySQL**.


### Coloque o projeto na pasta do XAMPP

Baixe/clone este repositório e coloque a pasta do projeto, com o nome Raisson, dentro da pasta `htdocs` do XAMPP:
C:\xampp\htdocs\Raisson


Se quiser, abra essa pasta no **VS Code** para ver e editar o código.


### Crie o banco de dados

Abra o **MySQL Workbench**, conecte no servidor local (`localhost`) e execute o script `Produtodb.sql`, que cria o banco `produtodb`, a tabela `Produto` e já insere alguns produtos de exemplo.



### Confira a conexão com o banco

Na sua máquina, troque as rotas do banco pelos seus dados.


### Acesse no navegador

Com o Apache e o MySQL ligados no XAMPP, abra o navegador e acesse:
http://localhost/Raisson/index.php


A lista de produtos vai aparecer. Para cadastrar um novo produto, clique em **Cadastrar Produto**