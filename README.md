# Mini Sistema de Gestão de Produtos

Este projeto foi desenvolvido como trabalho para a faculdade, com o objetivo de aplicar na prática conceitos de desenvolvimento web, programação orientada a objetos e integração com banco de dados.

A aplicação consiste em um sistema web simples para gerenciar produtos e fornecedores, feito em PHP puro, com MySQL usando PDO, Bootstrap na interface, interações com AJAX e uma cesta de produtos controlada por `SESSION`.

## Objetivo do trabalho

A proposta foi desenvolver um sistema funcional e organizado, permitindo praticar operações de cadastro, listagem, edição e exclusão, além de trabalhar conceitos como autenticação, sessões, relacionamento entre objetos e estruturação do projeto em camadas.

## Configuração padrão do banco

- Host: `localhost`
- Porta: `3306`
- Usuário: `root`
- Senha: em branco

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
