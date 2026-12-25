<?php
require __DIR__ . '/dados.php';

$exportar = $exportar ?? false;
$enviado = $exportar || ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST';
$selecionados = [];
$erros = [];

foreach ($produtos as $id => $produto) {
    if ($produto['padrao']) {
        $selecionados[] = $id;
    }
}

// Recebe os dados do formulário e confere as informações.
if ($enviado && !$exportar) {
    $selecionados = [];
    $itens = $_POST['produtos'] ?? [];

    if (is_array($itens)) {
        foreach ($itens as $id) {
            if (is_string($id) && isset($produtos[$id]) && !in_array($id, $selecionados, true)) {
                $selecionados[] = $id;
            }
        }
    }

    if (count($selecionados) < 10 || count($selecionados) > 20) {
        $erros[] = 'Selecione entre 10 e 20 produtos.';
    }

    $temSolido = false;
    $temLiquido = false;
    foreach ($selecionados as $id) {
        if ($produtos[$id]['grupo'] === 'solido') {
            $temSolido = true;
        } else {
            $temLiquido = true;
        }
    }

    if (!$temSolido || !$temLiquido) {
        $erros[] = 'Escolha pelo menos um alimento e uma bebida.';
    }

    $lista = $_POST['convidados'] ?? [];
    $lista = is_array($lista) ? $lista : [];

    if (count($lista) !== 30) {
        $erros[] = 'A lista precisa ter 30 convidados.';
    }

    $incompleto = false;
    for ($i = 0; $i < 30; $i++) {
        $linha = $lista[$i] ?? [];
        $linha = is_array($linha) ? $linha : [];
        $nome = $linha['nome'] ?? '';
        $tipo = $linha['tipo'] ?? '';
        $nome = is_string($nome) ? trim($nome) : '';

        if ($nome === '' || strlen($nome) > 240 || !in_array($tipo, ['adulto', 'crianca'], true)) {
            $incompleto = true;
        }

        $convidados[$i] = [
            'nome' => $nome,
            'tipo' => $tipo === 'crianca' ? 'crianca' : 'adulto'
        ];
    }

    if ($incompleto) {
        $erros[] = 'Confira o nome e o tipo de cada convidado.';
    }
}

$adultos = 0;
$criancas = 0;
foreach ($convidados as $convidado) {
    if ($convidado['tipo'] === 'crianca') {
        $criancas++;
    } else {
        $adultos++;
    }
}

$total = [
    'solido' => ['adulto' => 0, 'crianca' => 0, 'compra' => 0],
    'liquido' => ['adulto' => 0, 'crianca' => 0, 'compra' => 0]
];
$compras = [];
$resultado = $enviado && count($erros) === 0;

// Multiplica a porção de cada produto pela quantidade de convidados.
if ($resultado) {
    foreach ($produtos as $id => $produto) {
        if (in_array($id, $selecionados, true)) {
            $grupo = $produto['grupo'];
            $quantidade = ($produto['adulto'] * $adultos) + ($produto['crianca'] * $criancas);
            $produto['quantidade'] = $quantidade;
            $compras[] = $produto;
            $total[$grupo]['adulto'] += $produto['adulto'];
            $total[$grupo]['crianca'] += $produto['crianca'];
            $total[$grupo]['compra'] += $quantidade;
        }
    }
}

function texto($valor) {
    return htmlspecialchars($valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function quantidade($valor, $grupo) {
    $numero = rtrim(rtrim(number_format($valor / 1000, 3, ',', '.'), '0'), ',');
    return $numero . ($grupo === 'solido' ? ' kg' : ' L');
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Churrasco Steylon Tiago Silva</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="topo">
    <div class="container cabecalho">
        <div>
            <h1>CHURRASCO STEYLON TIAGO SILVA</h1>
            <p>Lista de compras para 30 convidados</p>
        </div>
        <nav aria-label="Navegação">
            <?php if (!$exportar): ?>
                <a href="#convidados">Convidados</a>
                <a href="#produtos">Produtos</a>
            <?php endif; ?>
            <?php if ($resultado): ?>
                <a href="#resultado">Resultado</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<main class="container">
    <div class="fotos" aria-label="Imagens ilustrativas de churrasco">
        <figure><div class="foto carnes" role="img" aria-label="Carnes na churrasqueira"></div><figcaption>Carnes</figcaption></figure>
        <figure><div class="foto acompanhamentos" role="img" aria-label="Acompanhamentos em uma mesa"></div><figcaption>Acompanhamentos</figcaption></figure>
        <figure><div class="foto bebidas" role="img" aria-label="Bebidas geladas"></div><figcaption>Bebidas</figcaption></figure>
    </div>

    <?php if ($exportar): ?>
        <p class="aviso">Exemplo de resultado gerado pelo programa PHP com a lista inicial de convidados e produtos. Esta versão é somente para consulta.</p>
    <?php endif; ?>

    <?php if ($resultado): ?>
        <section class="painel" id="resultado">
            <div class="titulo-secao">
                <h2>Lista de compras</h2>
                <span><?= count($compras) ?> produtos selecionados</span>
            </div>
            <div class="resumo">
                <div><span>Convidados</span><strong><?= count($convidados) ?></strong><small><?= $adultos ?> adultos e <?= $criancas ?> crianças</small></div>
                <div><span>Total de sólidos</span><strong><?= quantidade($total['solido']['compra'], 'solido') ?></strong><small>Carnes e acompanhamentos</small></div>
                <div><span>Total de líquidos</span><strong><?= quantidade($total['liquido']['compra'], 'liquido') ?></strong><small>Bebidas selecionadas</small></div>
            </div>
            <div class="estimativa">
                <div><b>Por adulto</b><span><?= $total['solido']['adulto'] ?> g de sólidos · <?= $total['liquido']['adulto'] ?> ml de líquidos</span></div>
                <div><b>Por criança</b><span><?= $total['solido']['crianca'] ?> g de sólidos · <?= $total['liquido']['crianca'] ?> ml de líquidos</span></div>
            </div>

            <?php foreach (['solido' => 'Alimentos sólidos', 'liquido' => 'Bebidas'] as $grupo => $titulo): ?>
                <h3><?= $titulo ?></h3>
                <div class="tabela">
                    <table>
                        <thead>
                            <tr><th scope="col">Produto</th><th scope="col">Por adulto</th><th scope="col">Por criança</th><th scope="col">Comprar</th></tr>
                        </thead>
                        <tbody>
                        <?php foreach ($compras as $produto): ?>
                            <?php if ($produto['grupo'] === $grupo): ?>
                                <tr>
                                    <td><?= texto($produto['nome']) ?></td>
                                    <td><?= $produto['adulto'] ?> <?= $grupo === 'solido' ? 'g' : 'ml' ?></td>
                                    <td><?= $produto['crianca'] ?> <?= $grupo === 'solido' ? 'g' : 'ml' ?></td>
                                    <td><strong><?= quantidade($produto['quantidade'], $grupo) ?></strong></td>
                                </tr>
                            <?php endif; ?>
                        <?php endforeach; ?>
                        </tbody>
                        <tfoot><tr><th scope="row">Total</th><td><?= $total[$grupo]['adulto'] ?> <?= $grupo === 'solido' ? 'g' : 'ml' ?></td><td><?= $total[$grupo]['crianca'] ?> <?= $grupo === 'solido' ? 'g' : 'ml' ?></td><td><?= quantidade($total[$grupo]['compra'], $grupo) ?></td></tr></tfoot>
                    </table>
                </div>
            <?php endforeach; ?>
            <h3>Lista de convidados</h3>
            <ol class="lista-convidados">
                <?php foreach ($convidados as $convidado): ?>
                    <li><?= texto($convidado['nome']) ?> <small><?= $convidado['tipo'] === 'crianca' ? 'Criança' : 'Adulto' ?></small></li>
                <?php endforeach; ?>
            </ol>
            <p class="nota">As quantidades são estimativas de consumo; na compra, ajuste de acordo com as embalagens e a preferência dos convidados. Os valores não incluem perdas, gelo ou carvão.</p>
            <button class="botao secundario" type="button" onclick="window.print()">Imprimir lista</button>
            <?php if (!$exportar): ?>
                <a class="botao secundario" href="#convidados">Editar lista</a>
            <?php endif; ?>
        </section>
    <?php elseif ($enviado): ?>
        <section class="erros" id="resultado" role="alert">
            <h2>Confira os dados</h2>
            <ul>
                <?php foreach ($erros as $erro): ?>
                    <li><?= texto($erro) ?></li>
                <?php endforeach; ?>
            </ul>
        </section>
    <?php endif; ?>

    <?php if (!$exportar): ?>
        <form method="post" action="#resultado">
            <section class="painel" id="convidados">
                <div class="titulo-secao">
                    <h2>Convidados</h2>
                    <span>30 pessoas</span>
                </div>
                <p class="instrucao">Altere os nomes e selecione se cada convidado é adulto ou criança. A lista inicial usa nomes fictícios.</p>
                <div class="campos-convidados">
                    <?php foreach ($convidados as $i => $convidado): ?>
                        <div class="campo-convidado">
                            <span class="numero"><?= $i + 1 ?>.</span>
                            <input type="text" name="convidados[<?= $i ?>][nome]" aria-label="Nome do convidado <?= $i + 1 ?>" value="<?= texto($convidado['nome']) ?>" maxlength="80" required>
                            <select name="convidados[<?= $i ?>][tipo]" aria-label="Tipo do convidado <?= $i + 1 ?>">
                                <option value="adulto" <?= $convidado['tipo'] === 'adulto' ? 'selected' : '' ?>>Adulto</option>
                                <option value="crianca" <?= $convidado['tipo'] === 'crianca' ? 'selected' : '' ?>>Criança</option>
                            </select>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>

            <section class="painel" id="produtos">
                <div class="titulo-secao">
                    <h2>Produtos</h2>
                    <span id="contagem"><?= count($selecionados) ?> selecionados</span>
                </div>
                <p class="instrucao">Marque entre 10 e 20 itens para sua lista de churrasco. As porções de adultos e crianças são estimadas previamente.</p>
                <div class="grupos">
                    <?php foreach (['solido' => 'Alimentos sólidos', 'liquido' => 'Bebidas'] as $grupo => $titulo): ?>
                        <fieldset>
                            <legend><?= $titulo ?></legend>
                            <div class="opcoes">
                                <?php foreach ($produtos as $id => $produto): ?>
                                    <?php if ($produto['grupo'] === $grupo): ?>
                                        <label class="opcao">
                                            <input type="checkbox" name="produtos[]" value="<?= texto($id) ?>" <?= in_array($id, $selecionados, true) ? 'checked' : '' ?>>
                                            <span><?= texto($produto['nome']) ?></span>
                                        </label>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </div>
                        </fieldset>
                    <?php endforeach; ?>
                </div>
                <div class="acoes">
                    <button type="submit" class="botao">Calcular lista de compras</button>
                    <a href="index.php" class="botao secundario">Restaurar exemplo</a>
                </div>
            </section>
        </form>
    <?php endif; ?>
</main>
<footer class="container rodape">PHP com MySQL - RD · Atividade Final · Steylon Tiago Silva</footer>

<?php if (!$exportar): ?>
<script>
    // Atualiza a quantidade marcada, sem interferir no cálculo feito pelo PHP.
    const itens = document.querySelectorAll('input[name="produtos[]"]');
    const contagem = document.querySelector('#contagem');
    itens.forEach(item => item.addEventListener('change', () => {
        contagem.textContent = document.querySelectorAll('input[name="produtos[]"]:checked').length + ' selecionados';
    }));
</script>
<?php endif; ?>
</body>
</html>
