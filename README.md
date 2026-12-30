# Projeto Vagas

Este é um projeto simples de gerenciamento de vagas desenvolvido em PHP com banco de dados MySQL. A aplicação permite que os usuários cadastrem, editem, excluam e pesquisem vagas de emprego, com a possibilidade de filtrar por status (ativa ou inativa).

## 📌 Funcionalidades

- ✅ Cadastrar vaga  
- 🔍 Pesquisar vagas (com filtro por status: ativa/inativa)  
- ✏️ Editar vaga  
- 🗑️ Excluir vaga  

## 🛠 Tecnologias Usadas

- PHP
- MySQL
- HTML/BOOTSTRAP

  <hr>

## ▶️ Como executar

**Requisitos:** PHP 8+ (com a extensão `pdo_mysql`) e MySQL ou MariaDB.

1. Clone o repositório: `git clone https://github.com/luksvini/Crud-PHP.git`
2. Crie o banco e a tabela importando o arquivo `schema.sql`:
   `mysql -u root -p < schema.sql`
3. Confira o usuário e a senha do banco em `app/Db/Database.php` (padrão: `root`, sem senha, banco `_vagas`).
4. Dentro da pasta do projeto, inicie o servidor embutido do PHP: `php -S localhost:8000`
5. Acesse `http://localhost:8000`

> As dependências (autoload do Composer) já estão na pasta `vendor/`. Se preferir, rode `composer install`.

## 🧱 Estrutura

- `app/Db/Database.php` – conexão e operações no banco com PDO (queries com parâmetros)
- `app/Db/Pagination.php` – paginação
- `app/Entity/Vaga.php` – entidade com cadastrar, atualizar, excluir e consultas
- `app/Interface/` – interfaces implementadas pelas classes
- `includes/` – telas (listagem, formulário, confirmação de exclusão)

## 🔒 Boas práticas aplicadas

- Consultas com **parâmetros (PDO)**, inclusive na busca e nos filtros, contra SQL injection
- Saída escapada com `htmlspecialchars` contra XSS
- Mensagens de erro do banco registradas em log, sem expor detalhes ao usuário
- Autoload **PSR-4** com Composer, namespaces e interfaces

## 🚧 Melhorias futuras

- Proteção contra CSRF nos formulários de cadastro, edição e exclusão
- Credenciais do banco em variáveis de ambiente (`.env`)
- Login e controle de acesso

## 📷 Capturas de Tela 
🔸 Tela Inicial (Lista de Vagas) <br>
<img src="https://github.com/user-attachments/assets/dbd5e442-1591-4880-8eba-b1a374d4cac3" alt="Captura de Tela" style="width: 70%; border-radius: 8px;" />

