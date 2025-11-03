# CRUD Empresa

Aplicação web simples em PHP que demonstra um site institucional com painel administrativo para gerenciamento de clientes e produtos. O projeto utiliza MySQL como banco de dados e Bootstrap para a camada visual, sendo ideal para estudos de operações CRUD e organização de um site corporativo básico.

## ✨ Funcionalidades

- Página inicial com carrossel e navegação para as principais seções do site.
- Seções institucionais: **Quem Somos** e **Fale Conosco**.
- Listagem pública de clientes e produtos cadastrados no banco de dados.
- Painéis administrativos independentes para clientes e produtos com operações:
  - Cadastro
  - Edição
  - Exclusão
  - Consulta dos registros existentes

## 🛠️ Tecnologias utilizadas

- [PHP 8+](https://www.php.net/)
- [MySQL/MariaDB](https://www.mysql.com/)
- [Bootstrap 5](https://getbootstrap.com/)
- HTML5 e CSS3

## 📁 Estrutura principal

```
crud_empresa.php/
├── admin_clientes/        # CRUD de clientes e conexão com o banco
├── admin_produtos/        # CRUD de produtos e conexão com o banco
├── index.php              # Roteador principal das páginas públicas
├── topo.php / menu.php    # Cabeçalho e navegação compartilhados
├── conteudo.php           # Carrossel exibido na página inicial
├── clientes.php           # Listagem pública de clientes
├── produtos.php           # Listagem pública de produtos
├── quemsomos.php          # Conteúdo institucional
└── faleconosco.php        # Formulário de contato (layout)
```

## 🚀 Como executar o projeto

1. **Clonar o repositório**
   ```bash
   git clone https://github.com/<seu-usuario>/crud_empresa.php.git
   cd crud_empresa.php
   ```
2. **Configurar o banco de dados**
   - Crie um banco de dados chamado `projeto1` (ou ajuste o nome nos arquivos `admin_clientes/config.inc.php` e `admin_produtos/config.inc.php`).
   - Crie as tabelas necessárias:

     ```sql
     CREATE TABLE clientes (
       id INT AUTO_INCREMENT PRIMARY KEY,
       nome VARCHAR(120) NOT NULL,
       cidade VARCHAR(120) NOT NULL,
       estado CHAR(2) NOT NULL
     );

     CREATE TABLE produtos (
       id INT AUTO_INCREMENT PRIMARY KEY,
       produto VARCHAR(120) NOT NULL,
       tipo VARCHAR(120) NOT NULL,
       preco DECIMAL(10,2) NOT NULL
     );
     ```

3. **Ajustar credenciais de conexão**
   - Informe usuário, senha e host do MySQL nos arquivos `admin_clientes/config.inc.php` e `admin_produtos/config.inc.php`.

4. **Iniciar um servidor PHP local**
 

5. **Acessar a aplicação**
   - Site público: [http://localhost:8000/index.php](http://localhost:8000/index.php)
   - Painel de clientes: [http://localhost:8000/admin_clientes/index.php?pg=admin_clientes](http://localhost:8000/admin_clientes/index.php?pg=admin_clientes)
   - Painel de produtos: [http://localhost:8000/admin_produtos/index.php?pg=admin_produto](http://localhost:8000/admin_produtos/index.php?pg=admin_produto)

## 🧩 Observações

- As operações administrativas não possuem autenticação; recomenda-se protegê-las antes de usar em produção.
- Para facilitar testes locais, utilize o servidor embutido do PHP ou configure um ambiente com Apache/Nginx.
- O layout utiliza componentes de exemplo do Bootstrap; personalize conforme a identidade visual da empresa.

## 📚 Recursos úteis

- Documentação do [MySQLi](https://www.php.net/manual/pt_BR/book.mysqli.php)
- Guia de [Bootstrap Carousels](https://getbootstrap.com/docs/5.3/components/carousel/)
- Tutorial oficial de [CRUD em PHP](https://www.php.net/manual/pt_BR/tutorial.forms.php)

Aproveite o projeto para experimentar, aprender e adaptar às necessidades da sua empresa! 🚀
