<?php
// Gera o hash da senha do painel administrativo.
// Uso, no terminal: php scripts/gerar-senha-admin.php
// Copie a linha mostrada para o arquivo .env do servidor.

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

const TAMANHO_MINIMO = 12;

fwrite(STDERR, 'Nova senha (mínimo de ' . TAMANHO_MINIMO . ' caracteres): ');
$senha = rtrim((string) fgets(STDIN), "\r\n");

if (strlen($senha) < TAMANHO_MINIMO) {
    fwrite(STDERR, "Senha curta demais.\n");
    exit(1);
}

// O bcrypt ignora o que passa de 72 bytes.
if (strlen($senha) > 72) {
    fwrite(STDERR, "Senha longa demais (máximo de 72 bytes).\n");
    exit(1);
}

echo "ADMIN_PASSWORD_HASH='" . password_hash($senha, PASSWORD_BCRYPT) . "'\n";
