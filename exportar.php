<?php
// Gera uma página HTML de exemplo para publicar no GitHub Pages.
if (PHP_SAPI !== 'cli') {
    exit('Este arquivo deve ser executado pelo terminal.');
}

$exportar = true;
require __DIR__ . '/index.php';
