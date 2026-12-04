<?php

require_once __DIR__ . '/../models/usuario.php';

function verificarContaSessao(string $tipoEsperado): ?array
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    $usuario = $_SESSION['usuario'] ?? null;
    if (!is_array($usuario) || ($usuario['tipo'] ?? '') !== $tipoEsperado) {
        return null;
    }

    $conta = (new Usuario())->buscarPorId((int) ($usuario['id'] ?? 0));
    if (
        !$conta ||
        (int) ($conta['ativo'] ?? 0) !== 1 ||
        ($conta['tipo'] ?? '') !== $tipoEsperado
    ) {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
        return null;
    }
    $_SESSION['usuario'] = [
        'id' => (int) $conta['id'],
        'nome' => $conta['nome_completo'],
        'tipo' => $conta['tipo'],
        'email' => $conta['email']
    ];
    return $conta;
}
