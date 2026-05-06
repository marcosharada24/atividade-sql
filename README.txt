# Segurança no Desenvolvimento de Aplicações - SQL Injection

## 👥 Integrantes da dupla
- marcos vinicius harada

---

## 📌 Objetivo do projeto

Este projeto tem como objetivo demonstrar vulnerabilidades de **SQL Injection** em aplicações web PHP e como corrigi-las utilizando boas práticas de segurança.

Foram criadas páginas com diferentes tipos de consultas ao banco de dados, inicialmente vulneráveis e posteriormente corrigidas.

---

# ⚠️ O que é SQL Injection

SQL Injection é uma vulnerabilidade que ocorre quando entradas do usuário são inseridas diretamente em comandos SQL sem tratamento adequado.

Isso permite que um atacante manipule a consulta e consiga:

- Bypass de login
- Acessar dados restritos
- Alterar ou excluir registros
- Executar comandos SQL indevidos

---

# 🔐 Vulnerabilidades e correções aplicadas

---

## 1. Login de usuários

### Problema
O login utilizava concatenação direta de strings no SQL, permitindo que o usuário alterasse a lógica da consulta.

### Impacto
- Acesso sem credenciais válidas
- Bypass de autenticação

### Correção
Foi utilizado **Prepared Statements**, separando o SQL dos dados do usuário.

---

## 2. Busca de usuário por ID

### Problema
O ID era inserido diretamente na consulta SQL.

### Impacto
- Manipulação da query
- Possível acesso indevido a registros

### Correção
- Uso de `prepare()`
- Validação de entrada como número inteiro

---

## 3. Busca de produtos (LIKE)

### Problema
A consulta LIKE concatenava diretamente o valor digitado pelo usuário.

### Impacto
- Possibilidade de manipulação da consulta
- Vazamento de dados

### Correção
- Uso de parâmetros no LIKE com `?`
- Controle do wildcard `%` no código PHP

---

## 4. Blind SQL Injection

### Problema
Mesmo sem exibir dados, a aplicação permitia inferência via respostas "encontrado/não encontrado".

### Impacto
- Enumeração de dados
- Exploração baseada em respostas booleanas

### Correção
- Uso de prepared statements
- Validação de entrada numérica
- Controle de lógica da consulta

---

## 5. Exclusão de registros (DELETE)

### Problema
Consultas de exclusão poderiam ser manipuladas via entrada do usuário.

### Impacto
- Possível exclusão em massa de dados

### Correção
- Uso de prepared statements
- Validação de ID como inteiro
- Simulação em ambiente de laboratório

---

# 🛡️ Boas práticas aplicadas

- Uso de Prepared Statements (`prepare`)
- Uso de `bind_param`
- Validação de entradas (`filter_input`, `ctype_digit`)
- Escape de saída com `htmlspecialchars`
- Remoção de SQL dinâmico

---

# 🚀 Conclusão

O sistema foi convertido de uma aplicação vulnerável para uma aplicação segura, eliminando completamente riscos de SQL Injection e aplicando boas práticas de desenvolvimento seguro em PHP.

---

# 📚 Objetivo educacional

Este projeto foi desenvolvido com fins acadêmicos para demonstrar:

- Como ataques de SQL Injection funcionam
- Como explorá-los em ambiente controlado
- Como mitigá-los corretamente em aplicações reais