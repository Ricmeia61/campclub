<?php if (PHP_SAPI !== 'cli') exit;
require 'config.php';
echo 'Senha do ADM0 (12 ou mais caracteres): '; $s = rtrim(fgets(STDIN), "\r\n");
if (strlen($s) < 12) exit("Senha curta.\n");
$pdo->prepare("INSERT INTO usuarios (nome,email,telefone,senha_hash,perfil,status) VALUES ('Administrador','ADM0','00000000000',?,'adm','aceito')")->execute([password_hash($s, PASSWORD_DEFAULT)]);
echo "ADM0 criado.\n";
