<?php

/**
 * Inicia a sessão PHP com cookie mais seguro.
 *
 * HttpOnly impede que JavaScript leia o cookie de sessão; SameSite=Lax impede que ele seja
 * enviado em requisições POST vindas de outros sites. O flag Secure só é ligado em HTTPS.
 * Use no lugar de session_start().
 */
function iniciar_sessao(): void
{
    if (session_status() !== PHP_SESSION_NONE) {
        return;
    }

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax'
    ]);

    session_start();
}
