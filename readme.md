SISTEMA DE ANÁLISE E GESTÃO DE ALUNOS
📝 Informações Essenciais
Este projeto é um trabalho acadêmico desenvolvido por Antonio Marlyson Soares de Oliveira para a disciplina de Banco de Dados, sob orientação do Professor Adeilson Sales Aragão.

O sistema foi construído utilizando PHP (com MySQLi Procedural), MySQL para o banco de dados, e Bootstrap 5 para o design responsivo do frontend, incluindo a biblioteca Chart.js para gráficos dinâmicos.

📖 Introdução e Objetivo
O Sistema de Análise e Gestão de Alunos é uma aplicação web completa focada em três pilares: autenticação segura, gerenciamento de dados (CRUD) e visualização estatística. Ele permite que a instituição cadastre novos alunos com detalhes demográficos e, em seguida, utilize um Dashboard interativo para analisar o corpo discente com base em cursos, bairros e outros indicadores.

✨ Módulos e Funcionalidades do Sistema
1. Módulo de Autenticação
O acesso ao sistema é protegido e exige autenticação:

Login e Cadastro de Usuário: O usuário pode fazer login (index.php) ou criar uma nova conta (telacadastro.php).

Segurança: As senhas dos usuários são armazenadas utilizando a função de criptografia MD5 no banco de dados.

Logout: Função para encerrar a sessão de forma segura (logout.php).

2. Módulo Dashboard (painel.php)
Esta é a área de análise do sistema, onde as informações são exibidas visualmente:

Indicadores Chave (KPIs): Apresentação do Total de Alunos e da Média de Idade dos cadastrados.

Gráfico Alunos por Curso: Gráfico de Rosca/Donut dinâmico que mostra a distribuição percentual dos alunos entre cursos como Desenvolvimento de Sistemas, Informática, Administração e Enfermagem.

Análise Demográfica: Gráfico de Barras que exibe a concentração de alunos nos principais bairros.

Relatórios SQL: O Dashboard inclui listas geradas por consultas SQL, como Responsáveis com Mais de Um Aluno, Alunos Mais Velhos/Novos e Top CEPs.

3. Módulo de Gerenciamento (CRUD)
O módulo permite a manutenção completa dos dados dos alunos:

Cadastro Detalhado: Formulário (cadastro2.php) para inserção de dados completos: Nome, Data de Nascimento, Endereço, Dados do Responsável e Curso.

Lista e Ações: A página alunos.php exibe todos os registros em uma tabela.

Edição e Exclusão: Suporte completo para Editar (editar_aluno.php) e Excluir registros com um clique.

📁 Estrutura do Repositório (Guia para o Professor)
O código está organizado de forma clara para facilitar a avaliação:

Arquivos CRUD/Lógica: salvar.php, editar_aluno.php, alunos.php

Arquivos de Visualização: painel.php, menu.php

Arquivos de Banco: conexao.php

Scripts Auxiliares: popular.php (para inserir 100 alunos para testes).

Arquivo SQL: O schema do banco de dados (tabelas users e alunos) deve estar contido em um arquivo .sql no repositório.

🚀 Guia de Configuração e Execução
1. Pré-requisitos e Banco de Dados
Instale o XAMPP ou WAMP para ter o servidor Apache e o MySQL.

No phpMyAdmin, crie um banco de dados chamado login (conforme conexao.php).

Importe o arquivo SQL do projeto para criar as tabelas users e alunos.

As credenciais de conexão são: Host (localhost), Usuário (root), Senha (vazia, '').

2. Execução e Acesso
Copie todos os arquivos do repositório para a pasta htdocs (XAMPP).

Inicie os serviços Apache e MySQL.

Acesse a URL no navegador: http://localhost/nome_da_pasta_do_projeto

Para acessar o Dashboard, utilize as seguintes credenciais:

Email: marly@gmail.com

Senha: 123

## 📸 TELAS DO SISTEMA

### 1. TELA DE LOGIN
![Login](login.png)
Página inicial para acessar o sistema

### 2. DASHBOARD 
![Dashboard](dashboard.png)
![Dashboard2](dashboard2.png)
Painel com gráficos e estatísticas

### 3. CADASTRO DE ALUNO
![Cadastro](cadastro.png)
Formulário para cadastrar novos alunos

### 4. LISTA DE ALUNOS
![Lista](alunos.png)
Os alunos cadastrados com paginação

