# Guia de Publicação no InfinityFree — Nexus Biblioteca

Este guia explica passo a passo como colocar o sistema **Nexus Biblioteca** no ar no site de hospedagem gratuita **InfinityFree**.

---

## 📋 Resumo das Adaptações Já Realizadas no Projeto

Para que o CodeIgniter 4 funcione perfeitamente no InfinityFree (onde todos os arquivos ficam dentro da pasta `htdocs/`), o projeto já foi configurado e preparado com:

1. **Arquivo `.htaccess` na Raiz**: Redireciona o tráfego da raiz para a pasta `public/` de forma transparente, protegendo pastas internas (`app`, `system`, `writable`, `tests`) e arquivos confidenciais (`.env`, `composer.json`, etc.).
2. **Ajuste em `public/.htaccess`**: Desativado o `Options +FollowSymlinks` (que costuma causar *Erro 500* nos servidores compartilhados do InfinityFree).
3. **URLs Amigáveis e Auto-detecção de Domínio (`app/Config/App.php`)**:
   - `indexPage = ''`: Remove o `index.php` da URL, gerando links limpos (ex: `/login`, `/bibliotecario/dashboard`).
   - `baseURL Dinâmico`: Detecta automaticamente o domínio do InfinityFree onde o site for aberto, evitando links ou folhas de estilo (CSS) quebrados.
4. **Script SQL Completo (`banco_infinityfree.sql`)**: Como o InfinityFree não possui acesso via terminal SSH para rodar `php spark migrate`, geramos o script SQL com todas as tabelas e dados de teste prontos para importar via phpMyAdmin.

---

## 🚀 Passo a Passo para Publicar no InfinityFree

### Passo 1: Criar sua Conta e Domínio no InfinityFree
1. Acesse [infinityfree.com](https://www.infinityfree.com) e crie sua conta (ou faça login).
2. No painel, clique em **Create Account**.
3. Escolha um subdomínio gratuito (exemplo: `nexus-biblioteca.infinityfreeapp.com` ou `biblioteca-walter.epizy.com`).
4. Conclua a criação da conta. Aguarde alguns instantes até a conta ficar com status **Active**.

---

### Passo 2: Criar o Banco de Dados MySQL
1. No painel da sua conta no InfinityFree, clique em **Control Panel** (cPanel).
2. Na seção **Databases**, clique em **MySQL Databases**.
3. Em *Create New Database*, digite um nome (ex.: `biblioteca`) e clique em **Create Database**.
4. Anote os dados de conexão exibidos na tela:
   - **MySQL Hostname** (ex.: `sql100.infinityfree.com` ou `sql205.epizy.com`)
   - **MySQL Database Name** (ex.: `if0_12345678_biblioteca`)
   - **MySQL Username** (ex.: `if0_12345678`)
   - **MySQL Password** (sua senha da conta InfinityFree, visível na aba *Account Details*)
   - **Port**: `3306`

---

### Passo 3: Importar o Banco de Dados (`banco_infinityfree.sql`)
1. Volte ao cPanel do InfinityFree e clique em **phpMyAdmin**.
2. Clique em **Connect** ao lado do banco de dados criado no Passo 2.
3. No phpMyAdmin, selecione o banco de dados na coluna da esquerda.
4. No menu superior, clique na aba **Import** (Importar).
5. Clique em **Escolher arquivo** e selecione o arquivo:
   `banco_infinityfree.sql` (localizado na pasta raiz deste projeto).
6. Role até o fim da página e clique em **Go** (Executar).
7. Todas as 8 tabelas com os dados de teste serão criadas com sucesso.

---

### Passo 4: Configurar as Credenciais no `.env`
Abra o arquivo `.env` na raiz do projeto e preencha as linhas do banco com os dados obtidos no Passo 2 (remova o `#` do início de cada linha):

```env
CI_ENVIRONMENT = production

# Opcional (o sistema detecta automaticamente se deixar em branco):
# app.baseURL = 'http://seu-subdominio.infinityfreeapp.com/'

database.default.hostname = sqlXXX.infinityfree.com
database.default.database = if0_XXXXXXXX_biblioteca
database.default.username = if0_XXXXXXXX
database.default.password = sua_senha_infinityfree
database.default.DBDriver = MySQLi
database.default.DBPrefix =
database.default.port = 3306
```

*(Dica: Se preferir, você também pode preencher esses mesmos dados diretamente no arquivo `app/Config/Database.php`).*

---

### Passo 5: Enviar os Arquivos para a Pasta `htdocs`

No InfinityFree, **todos** os arquivos devem ficar dentro da pasta **`htdocs`**.

#### Opção A: Envio Rápido via Arquivo ZIP (Recomendado)
1. Compacte todo o conteúdo do projeto em um arquivo `.zip` (atenção: compacte os arquivos e pastas diretamente, e não a pasta pai).
   > **Nota:** Não inclua a pasta `.git` nem o arquivo `banco_infinityfree.sql` dentro do zip para economizar espaço e tempo.
2. No painel do InfinityFree, abra o **File Manager**.
3. Entre na pasta **`htdocs`** e apague os arquivos padrão que já existirem lá (como `index2.html` ou `default.php`).
4. Clique em **Upload** -> **Upload Zip**.
5. Selecione o arquivo zip e aguarde o upload. O File Manager do InfinityFree descompactará todos os arquivos automaticamente dentro de `htdocs`.

#### Opção B: Envio via FTP (FileZilla)
1. No painel do InfinityFree, copie as credenciais de FTP (*FTP Hostname*, *FTP Username*, *FTP Password*, porta `21`).
2. Abra o **FileZilla** e conecte-se.
3. No painel remoto, abra a pasta **`htdocs`**.
4. Apague qualquer arquivo existente dentro de `htdocs`.
5. Arraste todos os arquivos e pastas deste projeto para dentro de `htdocs`.

A estrutura final dentro de `htdocs` no servidor ficará assim:
```text
htdocs/
├── .htaccess               <-- Arquivo de redirecionamento para public/
├── .env                    <-- Arquivo com as senhas e configs
├── app/
├── public/
├── system/
├── writable/
├── composer.json
└── spark
```

---

### Passo 6: Testar o Site no Ar
1. Abra seu navegador e acesse a URL do seu site (ex.: `http://seu-subdominio.infinityfreeapp.com`).
2. Você será direcionado para a tela de Login.
3. Teste o acesso com qualquer um dos usuários de teste:
   - **Bibliotecário:** CPF `11111111111` / Senha: `senha123`
   - **Aluno:** CPF `33333333333` / Senha: `senha123`
   - **Suporte:** CPF `22222222222` / Senha: `senha123`

---

## ⚠️ Solução de Problemas Comuns

- **Erro 500 (Internal Server Error):**
  - Verifique se o arquivo `.htaccess` na raiz e em `public/.htaccess` não contém `Options +FollowSymlinks`.
  - Verifique se a pasta `writable/` e suas subpastas (`writable/logs`, `writable/session`, `writable/cache`) têm permissão de escrita (permissão `755` ou `775`).
- **Erro de Conexão com o Banco de Dados:**
  - O InfinityFree **nunca** usa `localhost` ou `127.0.0.1` como hostname. Use sempre o hostname que começa com `sqlXXX.infinityfree.com` ou `sqlXXX.epizy.com`.
  - Verifique se o nome do banco e o usuário têm o prefixo `if0_...`.
