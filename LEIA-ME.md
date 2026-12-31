<<<<<<< HEAD
# CampClub — Sistema de Gestão da Associação Camping Clube 0.0.5

## Sobre o Projeto

O **CampClub** é um sistema web desenvolvido para gerenciamento e organização de dados da Associação Camping Clube, com foco na administração de usuários, comerciantes e moradores de Águas Lindas de Goiás.

O projeto está sendo desenvolvido por **Ricardo Alexandre Ferreira Alves** como parte do meu portfólio profissional, com o objetivo de aplicar e demonstrar conhecimentos em desenvolvimento web, programação e gerenciamento de banco de dados.

## Status do Projeto

**Em desenvolvimento**

O sistema está em constante evolução, recebendo novas funcionalidades, melhorias na interface e aprimoramentos na estrutura do banco de dados.

## Tecnologias Utilizadas

- PHP — Desenvolvimento do back-end.
- MySQL — Gerenciamento e armazenamento de dados.
- HTML5 — Estrutura das páginas.
- CSS3 — Estilização e interface visual.
- JavaScript — Interatividade e funcionalidades.
- XAMPP — Ambiente de desenvolvimento local.
- Git e GitHub — Controle de versão.

## Funcionalidades

- Cadastro de usuários.
- Cadastro de moradores.
- Cadastro de comerciantes.
- Sistema de autenticação e login.
- Integração com banco de dados MySQL.
- Organização e gerenciamento de informações.
- Interface web para acesso ao sistema.

As funcionalidades estão sujeitas a alterações durante o desenvolvimento.

## Como Executar o Projeto

1. Instale o [XAMPP](https://www.apachefriends.org/).
2. Clone este repositório:

   ```bash
   git clone URL_DO_REPOSITORIO
   ```

3. Coloque a pasta do projeto dentro do diretório `htdocs`.
4. Inicie os serviços Apache e MySQL.
5. Importe o banco de dados pelo phpMyAdmin.
6. Configure a conexão com o banco de dados.
7. Acesse pelo navegador:

   ```text
   http://localhost/campclub
   ```

## Desenvolvedor

**Ricardo Alexandre Ferreira Alves**

- Estudante de Análise e Desenvolvimento de Sistemas — UNICESUMAR.
- Formação prática em Desenvolvimento de Software.
- Conhecimentos em PHP, MySQL, HTML, CSS e JavaScript.

## Objetivo do Projeto

Este projeto tem finalidade educacional e de portfólio, buscando aprimorar conhecimentos técnicos e demonstrar habilidades práticas na construção de aplicações web e sistemas integrados a bancos de dados.

---

Desenvolvido por Ricardo Alexandre Ferreira Alves.
=======
# Campclub v0.0.3

## Instalar (XAMPP)
1. XAMPP Control Panel: Start em **Apache** e **MySQL**.
2. Copie a pasta `campclub003` para `C:\xampp\htdocs\`.
3. phpMyAdmin (http://localhost/phpmyadmin) > **Importar** > `database.sql` (cria o banco novo `campclub003`; os antigos ficam intactos, mas os dados de teste não são copiados).
4. Acesse http://localhost/campclub003
5. ADM: usuário `ADM0`, senha inicial `ADM` (o sistema obriga a trocar no primeiro login).

## Imagem do Camping Club
A página principal usa uma imagem provisória (`assets/campclub-placeholder.svg`).
Para usar a sua foto, salve-a como **`assets/campclub.jpg`**. Ela cobre a página de um canto ao outro; se o arquivo não existir, aparece a provisória.

## O que mudou no 0.0.3
- **ADM aceita qualquer um, em qualquer ordem:** os seletores da lista salvam NA HORA no banco (aparece "✓ salvo"), sem botão OK e sem recarregar a página. Dá para marcar vários e usar "Aceitar / Recusar selecionados", e há busca.
- **Censo antes da aprovação:** quem acabou de se cadastrar já preenche seus dados, a moradia (quadra, lote, casas, pessoas) e envia comprovantes. O ADM vê tudo isso na lista de pendentes para conferir se mora mesmo no Camping Club.
- **Página principal** (depois de aceito): imagem de fundo de ponta a ponta, anúncios da associação (o ADM publica e remove) e menu lateral ☰ com botão de fechar.
- **Menu:** Associado, Meus Documentos, Meus Dados, Meu comércio (só comerciante), mais Área da Associação para quem tem acesso.
- **Meus Dados:** nome, idade (agora também no cadastro), e-mail, telefone, quantas pessoas moram com você e troca de senha. O "olho" só mostra o que você digitou no campo da senha atual se ela estiver correta. A senha guardada aparece como ••••••••, porque fica criptografada e nem o sistema consegue lê-la.
- **Meu comércio:** nome, ramo, CNPJ (opcional, validado), local, descrição e foto opcional da loja ou barraquinha.
- **Página principal do ADM0 e do alto escalão:** painel com pessoas no Camping Club, casas, apartamentos, idade média e faixas (adolescente até 17, adulto 18 a 59, idoso 60+), e abaixo os pendentes de associados, moradores e comerciantes. O ADM edita; o alto escalão só visualiza.

## Faixas etárias
Usam a idade informada por cada pessoa cadastrada e aceita (não a idade de todos que moram na casa).

## Versão 0.0.8
1. Importe database.sql (cria o banco campclub007; os antigos continuam).
2. Na pasta do site: C:\xampp\php\php.exe criar_admin.php
3. Entre como ADM0 com a senha criada.
4. 2FA: menu "Verificação em duas etapas".
>>>>>>> 530b0f4 (Atualização completa do CampClub)
