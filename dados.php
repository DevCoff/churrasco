<?php

// Porções estimadas em gramas (g) ou mililitros (ml) por pessoa.
$produtos = [
    'carne'      => ['nome' => 'Carne bovina',  'grupo' => 'solido', 'adulto' => 180, 'crianca' => 90,  'padrao' => true],
    'frango'     => ['nome' => 'Frango',        'grupo' => 'solido', 'adulto' => 100, 'crianca' => 50,  'padrao' => true],
    'linguica'   => ['nome' => 'Linguiça',      'grupo' => 'solido', 'adulto' => 90,  'crianca' => 45,  'padrao' => true],
    'porco'      => ['nome' => 'Carne suína',   'grupo' => 'solido', 'adulto' => 80,  'crianca' => 40,  'padrao' => false],
    'coracao'    => ['nome' => 'Coração',       'grupo' => 'solido', 'adulto' => 60,  'crianca' => 30,  'padrao' => false],
    'pao_alho'   => ['nome' => 'Pão de alho',   'grupo' => 'solido', 'adulto' => 60,  'crianca' => 30,  'padrao' => true],
    'farofa'     => ['nome' => 'Farofa',        'grupo' => 'solido', 'adulto' => 40,  'crianca' => 20,  'padrao' => true],
    'arroz'      => ['nome' => 'Arroz',         'grupo' => 'solido', 'adulto' => 60,  'crianca' => 30,  'padrao' => true],
    'vinagrete'  => ['nome' => 'Vinagrete',     'grupo' => 'solido', 'adulto' => 50,  'crianca' => 25,  'padrao' => true],
    'maionese'   => ['nome' => 'Maionese',      'grupo' => 'solido', 'adulto' => 60,  'crianca' => 30,  'padrao' => true],
    'salada'     => ['nome' => 'Salada',        'grupo' => 'solido', 'adulto' => 50,  'crianca' => 25,  'padrao' => true],
    'queijo'     => ['nome' => 'Queijo coalho', 'grupo' => 'solido', 'adulto' => 60,  'crianca' => 30,  'padrao' => false],
    'legumes'    => ['nome' => 'Legumes',       'grupo' => 'solido', 'adulto' => 60,  'crianca' => 30,  'padrao' => false],
    'pao'        => ['nome' => 'Pão francês',   'grupo' => 'solido', 'adulto' => 50,  'crianca' => 25,  'padrao' => false],
    'abacaxi'    => ['nome' => 'Abacaxi',       'grupo' => 'solido', 'adulto' => 80,  'crianca' => 40,  'padrao' => false],
    'agua'       => ['nome' => 'Água',          'grupo' => 'liquido','adulto' => 400, 'crianca' => 300, 'padrao' => true],
    'refri'      => ['nome' => 'Refrigerante',  'grupo' => 'liquido','adulto' => 350, 'crianca' => 250, 'padrao' => true],
    'suco'       => ['nome' => 'Suco',          'grupo' => 'liquido','adulto' => 200, 'crianca' => 250, 'padrao' => true],
    'cha'        => ['nome' => 'Chá gelado',    'grupo' => 'liquido','adulto' => 200, 'crianca' => 150, 'padrao' => false],
    'agua_gas'   => ['nome' => 'Água com gás',  'grupo' => 'liquido','adulto' => 200, 'crianca' => 150, 'padrao' => false]
];

// Lista inicial fictícia com 20 adultos e 10 crianças.
$convidados = [
    ['nome' => 'Paula',           'tipo' => 'adulto'],
    ['nome' => 'Filho de Paula 1','tipo' => 'crianca'],
    ['nome' => 'Filho de Paula 2','tipo' => 'crianca'],
    ['nome' => 'Bruno',           'tipo' => 'adulto'],
    ['nome' => 'Mariana',         'tipo' => 'adulto'],
    ['nome' => 'Lucas',           'tipo' => 'crianca'],
    ['nome' => 'Carlos',          'tipo' => 'adulto'],
    ['nome' => 'Ana',             'tipo' => 'adulto'],
    ['nome' => 'Sofia',           'tipo' => 'crianca'],
    ['nome' => 'Rafael',          'tipo' => 'adulto'],
    ['nome' => 'Juliana',         'tipo' => 'adulto'],
    ['nome' => 'Pedro',           'tipo' => 'crianca'],
    ['nome' => 'Marcos',          'tipo' => 'adulto'],
    ['nome' => 'Patrícia',        'tipo' => 'adulto'],
    ['nome' => 'Lara',            'tipo' => 'crianca'],
    ['nome' => 'André',           'tipo' => 'adulto'],
    ['nome' => 'Fernanda',        'tipo' => 'adulto'],
    ['nome' => 'Miguel',          'tipo' => 'crianca'],
    ['nome' => 'Ricardo',         'tipo' => 'adulto'],
    ['nome' => 'Camila',          'tipo' => 'adulto'],
    ['nome' => 'Alice',           'tipo' => 'crianca'],
    ['nome' => 'Gustavo',         'tipo' => 'adulto'],
    ['nome' => 'Renata',          'tipo' => 'adulto'],
    ['nome' => 'João',            'tipo' => 'crianca'],
    ['nome' => 'Daniel',          'tipo' => 'adulto'],
    ['nome' => 'Beatriz',         'tipo' => 'adulto'],
    ['nome' => 'Helena',          'tipo' => 'crianca'],
    ['nome' => 'Felipe',          'tipo' => 'adulto'],
    ['nome' => 'Larissa',         'tipo' => 'adulto'],
    ['nome' => 'Roberto',         'tipo' => 'adulto']
];
