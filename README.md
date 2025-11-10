# 🛍️ Projeto Fabiana Final

## 📘 Descrição do Sistema
O **Projeto Fabiana Final** é uma aplicação web desenvolvida em **Laravel** com foco em **gestão de produtos e usuários**, incluindo também a **consulta de clima da cidade de Guarapuava (PR)**.  
O sistema integra front-end e back-end de forma simples e intuitiva, permitindo ao usuário realizar operações CRUD (Create, Read, Update, Delete) de forma eficiente.

---

## ⚙️ Funcionalidades Principais

### 👥 Gestão de Usuários
- Cadastro de novos usuários.
- Edição e exclusão de usuários existentes.
- Sistema de login e autenticação com controle de acesso.

### 🌦️ Consulta de Clima
- Exibição do clima atual de **Guarapuava - Paraná**.
- Consumo de uma **API externa de previsão do tempo**.
- Interface dinâmica com atualização automática.

### 🧾 Gestão de Produtos
- Cadastro, edição, listagem e exclusão de produtos.
- Validação de campos obrigatórios.
- Interface simples e responsiva.
- Feedback visual após cada operação (mensagens de sucesso/erro).

### 🔒 Segurança e Estrutura
- Middleware de autenticação para proteger rotas internas.
- Banco de dados relacional com migrações e seeds.
- Uso de rotas nomeadas e controllers bem estruturados.

---

## 🧪 Testes Realizados

Abaixo estão documentados os tipos de testes aplicados no sistema, com seus respectivos objetivos e resultados esperados.

---

### 🧩 Teste de Sistema

**Objetivo:**  
Verificar o funcionamento completo do CRUD de produtos (criação, edição e exclusão), garantindo que todas as camadas (frontend, backend e banco de dados) funcionem integradas.

**Cenário Testado:**  
1. Cadastrar um novo produto.  
2. Editar as informações do produto.  
3. Excluir o produto e confirmar remoção da listagem.

**Resultado Esperado:**  
- Produto criado, editado e removido com sucesso.  
- Nenhum erro de interface ou de banco de dados.  

**Status:** ✅ Passou

---

### 👤 Teste de Usuário

**Objetivo:**  
Validar o fluxo completo de uso do sistema por um usuário comum, desde o login até o cadastro de produto e consulta do clima.

**Cenário Testado:**  
1. Usuário realiza login.  
2. Visualiza o clima de Guarapuava-PR.  
3. Cadastra um novo produto.  
4. Encerra a sessão.  

**Resultado Esperado:**  
Fluxo intuitivo, sem falhas, com exibição correta dos dados.  

**Status:** ✅ Passou  

**Observações:**  
Usuários relataram facilidade de navegação e clareza nas mensagens de feedback.

---

### ⚙️ Testes Unitários

**Objetivo:**  
Garantir o funcionamento correto das funções e métodos principais do sistema, de forma isolada.  
Exemplo:  
- Verificar se a função de cálculo de preço ou validação de campos retorna o valor correto.  
- Testar se o modelo `Produto` se comporta corretamente nas operações básicas.

**Ferramenta Utilizada:**  
[PHPUnit](https://phpunit.de/)

**Comando Executado:**  
```bash
php artisan test
