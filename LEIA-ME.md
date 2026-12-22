# Campclub v0.0.5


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
