# Orelhão Chan

## 📋 Sobre o Projeto

Orelhão Chan é um fórum anônimo (image board) onde usuários podem criar discussões e postar mensagens.

## 🚀 Tecnologias Utilizadas

- PHP (Backend)
- TypeScript (Frontend)
- MySQL/MariaDB

## 📁 Estrutura do Projeto
# Estrutura do projeto 
```cmd
chan/
┣ api/
┃ ┣ create_post.php 
┃ ┣ create_thread.php
┃ ┣ get_posts.php
┃ ┗ get_threads.php
┣ assets/
┃ ┣ css/
┃ ┃ ┗ style.css
┃ ┣ js/
┃ ┃ ┗ main.js
┃ ┗ ts/
┃   ┗ main.ts
┣ includes/
┃ ┣ config.php
┃ ┗ functions.php
┣ board.php
┣ index.php
┣ package-lock.json
┣ package.json
┣ README.md
┣ thread.php
┗ tsconfig.json
```

## ⚙️ Instalação

1. Clone o repositório
2. Importe o arquivo `README/minichan.sql` para seu MySQL
3. Configure o banco em `includes/config.php`
4. Execute `npm install` para instalar dependências
5. Compile o TypeScript: `npm run build` (se tiver script configurado)

## 📝 Licença

Este projeto está sob a licença MIT - veja o arquivo [LICENSE](LICENSE) para mais detalhes.
