<?php
// Testes de funcionamento executados pelo terminal ou pelo GitHub Actions.
if (PHP_SAPI !== 'cli') {
    exit('Este arquivo deve ser executado pelo terminal.');
}

require __DIR__ . '/dados.php';
$cenario = $argv[1] ?? 'exemplo';

if ($cenario === 'exemplo') {
    $exportar = true;
} elseif ($cenario === 'formulario') {
    $_SERVER['REQUEST_METHOD'] = 'GET';
} elseif ($cenario === 'alterado') {
    $_SERVER['REQUEST_METHOD'] = 'POST';
    $convidados[0] = ['nome' => '<b>Teste</b>', 'tipo' => 'crianca'];
    $_POST = ['produtos' => array_keys($produtos), 'convidados' => $convidados];
} elseif ($cenario === 'invalido') {
    $_SERVER['REQUEST_METHOD'] = 'POST';
    $_POST = ['produtos' => ['carne'], 'convidados' => []];
} else {
    exit(1);
}

ob_start();
require __DIR__ . '/index.php';
$html = ob_get_clean();

if ($cenario === 'exemplo') {
    $ok = $resultado && $adultos === 20 && $criancas === 10
        && count($compras) === 12 && $total['solido']['compra'] === 17250
        && $total['liquido']['compra'] === 27000;
} elseif ($cenario === 'formulario') {
    $ok = !$resultado && strpos($html, 'Calcular lista de compras') !== false;
} elseif ($cenario === 'alterado') {
    $ok = $resultado && $adultos === 19 && $criancas === 11
        && count($compras) === 20 && $total['solido']['compra'] === 26460
        && $total['liquido']['compra'] === 37750
        && strpos($html, '&lt;b&gt;Teste&lt;/b&gt;') !== false
        && strpos($html, '<b>Teste</b>') === false;
} else {
    $ok = !$resultado && count($erros) > 0 && strpos($html, 'Confira os dados') !== false;
}

if (!$ok) {
    fwrite(STDERR, "Falha no teste: $cenario\n");
    exit(1);
}

echo "Teste aprovado: $cenario\n";
