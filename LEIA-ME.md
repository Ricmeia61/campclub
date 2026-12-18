# Campclub v0.0.1 - passo a passo

1. Abra o XAMPP Control Panel e clique em Start em **Apache** e **MySQL**.
2. Copie a pasta `campclub` para `C:\xampp\htdocs\` (ficando `C:\xampp\htdocs\campclub`).
3. Abra http://localhost/phpmyadmin, vá em **Importar**, escolha `database.sql` e clique em Importar.
   (Isso cria o banco `campclub` com as tabelas `usuarios` e `censo`.)
4. Abra http://localhost/campclub no navegador. Cadastre-se e responda o censo.
5. Para ver os dados salvos: phpMyAdmin > banco `campclub` > tabela `usuarios` ou `censo` > Procurar.

Dica VS Code: abra a pasta `C:\xampp\htdocs\campclub` direto no VS Code e edite lá; basta recarregar o navegador.

## Como funciona
- `config.php`: conecta no MySQL (root, sem senha, padrão do XAMPP) e inicia a sessão.
- `cadastro.php`: valida e grava em `usuarios` (senha guardada com `password_hash`, nunca em texto puro).
- `login.php`: confere e-mail/senha com `password_verify`.
- `censo.php`: só abre logado; grava as respostas em `censo` e mostra um resumo.
- Todas as consultas usam `prepare()`/`execute()` (protege contra SQL injection).
