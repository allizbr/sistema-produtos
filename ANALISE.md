# Etapa 1 - Análise do Sistema

## Telas previstas

- `login.php`: autenticação do usuário
- `cadastro.php`: cadastro de usuários com senha em hash
- `dashboard.php`: painel inicial com visão resumida do sistema
- `fornecedores.php`: cadastro e listagem AJAX de fornecedores
- `produtos.php`: cadastro e listagem AJAX de produtos, com seleção para cesta
- `cesta.php`: exibição dos produtos selecionados, total de itens e valor total

## Elementos visuais

- Menu de navegação nas telas públicas e autenticadas
- Formulários com Bootstrap
- Cards para separar as áreas de cadastro, listagem e resumo
- Tabelas responsivas para listagem
- Alertas visuais para mensagens do sistema

## Regras de negócio consideradas

- Criação automática do banco e das tabelas
- Relacionamento entre `Produto` e `Fornecedor`, tanto no banco de dados quanto nos objetos PHP
- Autenticação por sessão
- Atualização de produtos e fornecedores sem recarregar a página
- Cesta em `SESSION`, sem quantidade e sem duplicidade
