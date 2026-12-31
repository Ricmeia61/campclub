<?php // TOTP (RFC 6238), compatível com Google/Microsoft Authenticator
function totp_novo() { $a = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567'; $s = ''; for ($i = 0; $i < 32; $i++) $s .= $a[random_int(0, 31)]; return $s; }
function totp_codigo($segredo, $passo) {
    $bits = ''; foreach (str_split($segredo) as $c) $bits .= sprintf('%05b', strpos('ABCDEFGHIJKLMNOPQRSTUVWXYZ234567', $c));
    $chave = ''; foreach (str_split($bits, 8) as $b) if (strlen($b) === 8) $chave .= chr(bindec($b));
    $h = hash_hmac('sha1', pack('J', $passo), $chave, true); $o = ord($h[19]) & 15;
    return str_pad((unpack('N', substr($h, $o, 4))[1] & 0x7fffffff) % 1000000, 6, '0', STR_PAD_LEFT);
}
// devolve o passo aceito (maior que o último usado) ou 0
function totp_passo($segredo, $codigo, $ultimo) {
    for ($p = intdiv(time(), 30) - 1; $p <= intdiv(time(), 30) + 1; $p++)
        if ($p > $ultimo && hash_equals(totp_codigo($segredo, $p), $codigo)) return $p;
    return 0;
}
