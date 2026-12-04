<?php

/**
 * Trata como vazio todo parâmetro de $_GET e $_POST enviado como array (campo[]=valor).
 *
 * Nenhum formulário do projeto envia arrays. Sem isso, funções como trim(), strlen() e
 * strtolower() recebem um array e a página termina em erro fatal (TypeError) ou em aviso
 * "Array to string conversion", expondo o caminho do servidor.
 */
function normalizar_entrada(): void
{
    foreach ($_GET as $chave => $valor) {
        if (!is_string($valor)) {
            $_GET[$chave] = '';
        }
    }

    foreach ($_POST as $chave => $valor) {
        if (!is_string($valor)) {
            $_POST[$chave] = '';
        }
    }
}
