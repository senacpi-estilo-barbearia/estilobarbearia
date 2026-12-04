<?php

require_once __DIR__ . '/../../../backend/services/sessao.php';
iniciar_sessao();
require_once __DIR__ . '/../../../backend/services/entrada.php';
normalizar_entrada();

require_once __DIR__ . '/../../../backend/models/usuario.php';

// Verificar se existe uma sessão administrativa.
if (
    !isset($_SESSION['usuario']) ||
    !is_array($_SESSION['usuario']) ||
    ($_SESSION['usuario']['tipo'] ?? '') !== 'admin'
) {
    header('Location: ../login.php');
    exit;
}

// Permitir somente requisições POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: clientes.php');
    exit;
}

// Validar o token CSRF.
$token = $_POST['csrf_token'] ?? '';

if (
    !is_string($token) ||
    empty($_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $token)
) {
    $_SESSION['mensagem_erro'] = 'Solicitação inválida. Tente novamente.';
    header('Location: clientes.php');
    exit;
}

// Validar o ID recebido.
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    $_SESSION['mensagem_erro'] = 'Cliente inválido.';
    header('Location: clientes.php');
    exit;
}

try {
    $usuarioModel = new Usuario();

    // Confirmar a identidade do administrador no banco.
    $idAdmin = (int) ($_SESSION['usuario']['id'] ?? 0);
    $admin = $usuarioModel->buscarPorId($idAdmin);

    if (!$admin || ($admin['tipo'] ?? '') !== 'admin') {
        $_SESSION = [];
        session_destroy();

        header('Location: ../login.php');
        exit;
    }

    // Confirmar que o registro pertence a um cliente.
    $cliente = $usuarioModel->buscarPorId($id);

    if (!$cliente || ($cliente['tipo'] ?? '') !== 'cliente') {
        $_SESSION['mensagem_erro'] = 'Cliente não encontrado.';
        header('Location: clientes.php');
        exit;
    }

    // Executar a exclusão.
    $excluido = $usuarioModel->excluirCliente($id);

    if ($excluido) {
        $_SESSION['mensagem_sucesso'] = 'Cliente excluído com sucesso!';
    } else {
        $_SESSION['mensagem_erro'] = 'Não foi possível excluir o cliente.';
    }

} catch (PDOException $e) {
    $_SESSION['mensagem_erro'] = 'Não foi possível excluir o cliente. Verifique se existem registros vinculados a ele.';
}

header('Location: clientes.php');
exit;
