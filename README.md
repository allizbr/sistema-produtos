# Mini Sistema de Gestão de Produtos

Este projeto foi desenvolvido como um sistema web simples para gerenciar produtos e fornecedores. A aplicação foi feita em PHP puro, com MySQL usando PDO, Bootstrap na interface, algumas interações com AJAX e uma cesta de produtos controlada por `SESSION`.

A proposta foi criar um sistema funcional e organizado com orientação a objetos, permitindo praticar conceitos importantes de desenvolvimento web de forma direta.

## Configuração padrão do banco

- Host: `localhost`
- Porta: `3306`
- Usuário: `root`
- Senha: 

## Organização do projeto

- `classes/Models`: reúne as classes `Usuario`, `Fornecedor` e `Produto`
- `classes/Repositories`: faz a comunicação com o banco usando PDO
- `classes/Services`: concentra regras como autenticação e cesta
- `classes/View`: cuida da renderização das listagens com AJAX
- `classes/Core`: contém classes centrais, como conexão com banco, resposta HTTP e mensagens

O relacionamento entre os objetos aparece principalmente na classe `Produto`, que mantém associação com um objeto `Fornecedor`.

## Funcionalidades

- Cadastro, edição, exclusão e listagem de fornecedores
- Cadastro, edição, exclusão e listagem de produtos
- Operações com AJAX em fornecedores e produtos
- Cesta de produtos com controle por sessão
- Campos extras em fornecedores, como `telefone` e `endereco`
- Campos extras em produtos, como `categoria` e `descricao`

## Fluxo das páginas

- `cadastro.php`: realiza o cadastro de usuários com senha em hash SHA256
- `login.php`: faz a autenticação do usuário por sessão
- `fornecedores.php`: permite gerenciar os fornecedores
- `produtos.php`: permite gerenciar os produtos e adicionar itens à cesta
- `cesta.php`: exibe os produtos selecionados, a quantidade total de itens e o valor acumulado
