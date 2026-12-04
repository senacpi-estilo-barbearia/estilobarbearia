<?php

require_once __DIR__ . '/../models/usuario.php';
require_once __DIR__ . '/../models/fidelidade.php';

$falhas = 0;

$testar = static function (string $nome, bool $resultado) use (&$falhas): void {
    if ($resultado) {
        echo "[OK] {$nome}" . PHP_EOL;
        return;
    }
    $falhas++;
    echo "[FALHA] {$nome}" . PHP_EOL;
};

$testar('CPF válido', Usuario::cpfValido('52998224725'));
$testar('CPF inválido rejeitado', !Usuario::cpfValido('11111111111'));

$fidelidade = new Fidelidade();
$planos = $fidelidade->listarPlanos();
$nomes = array_column($planos, 'nome');
$testar('Planos Bronze, Prata e Ouro', $nomes === ['Bronze', 'Prata', 'Ouro']);

$lojaCss = file_get_contents(__DIR__ . '/../../frontend/css/loja.css');
$cartCss = file_get_contents(__DIR__ . '/../../frontend/css/carrinhoCompras.css');
$perfilCss = file_get_contents(__DIR__ . '/../../frontend/css/meuPerfil.css');
$testar('Imagens da loja limitadas por object-fit', is_string($lojaCss) && str_contains($lojaCss, 'object-fit: cover'));
$testar('Imagens do carrinho limitadas por object-fit', is_string($cartCss) && str_contains($cartCss, 'object-fit: cover'));
$testar('Fotos de perfil limitadas por object-fit', is_string($perfilCss) && str_contains($perfilCss, 'object-fit: cover'));

$cadastro = file_get_contents(__DIR__ . '/../../frontend/pages/cadastro.php');
$testar('Link antigo da política removido', is_string($cadastro) && str_contains($cadastro, 'href="privacidadeConta.php"'));

echo PHP_EOL . ($falhas === 0 ? 'Todos os testes passaram.' : "{$falhas} teste(s) falharam.") . PHP_EOL;
exit($falhas === 0 ? 0 : 1);
