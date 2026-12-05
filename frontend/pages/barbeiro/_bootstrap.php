<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../../backend/models/usuario.php';
require_once __DIR__ . '/../../../backend/models/agendamento.php';

if (!isset($_SESSION['usuario']) || !is_array($_SESSION['usuario'])) {
    header('Location: ../login.php');
    exit;
}

if (($_SESSION['usuario']['tipo'] ?? '') !== 'barbeiro') {
    if (($_SESSION['usuario']['tipo'] ?? '') === 'admin') {
        header('Location: ../admin/agenda.php');
    } else {
        header('Location: ../login.php');
    }
    exit;
}

$barbeiroModel = new Usuario();
$barbeiroAccount = $barbeiroModel->buscarPorId((int) ($_SESSION['usuario']['id'] ?? 0));
$barbeiroVinculo = $barbeiroModel->buscarProfissionalVinculado((int) ($_SESSION['usuario']['id'] ?? 0));
if (
    !$barbeiroAccount
    || ($barbeiroAccount['tipo'] ?? '') !== 'barbeiro'
    || !$barbeiroVinculo
) {
    $_SESSION = [];
    session_destroy();
    header('Location: ../login.php');
    exit;
}

$barbeiroId = (int) $barbeiroVinculo['id'];
$barbeiroNome = (string) $barbeiroVinculo['nome'];
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function barbeiro_e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function barbeiro_csrf_valido(): bool
{
    $token = $_POST['csrf_token'] ?? '';
    return is_string($token)
        && isset($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}
