# Churrasco

Projeto desenvolvido para a atividade prática final do curso PHP com MySQL - RD.

A ideia do programa é facilitar a organização de um churrasco para 30 pessoas. É possível editar os convidados, informar quem é adulto ou criança e escolher os produtos que serão comprados.

## Como funciona

- Lista de 30 convidados com nomes fictícios.
- Seleção de 10 a 20 produtos, incluindo alimentos e bebidas.
- Cálculo das quantidades com base nas porções de adultos e crianças.
- Lista de compras com os totais em quilos e litros.

O cálculo de cada produto é feito multiplicando a porção de adulto pelo número de adultos e a porção de criança pelo número de crianças, somando os dois valores. As quantidades são estimativas.

## Como executar

1. Coloque a pasta do projeto em `C:\xampp\htdocs\churrasco`.
2. Inicie o Apache no XAMPP.
3. Acesse [http://localhost/churrasco/](http://localhost/churrasco/).
4. Edite os convidados, selecione os produtos e clique em **Calcular lista de compras**.

Não é necessário utilizar um banco de dados.

## Arquivos do projeto

| Arquivo | Função |
| --- | --- |
| `dados.php` | Lista de produtos, convidados e porções. |
| `index.php` | Formulário, validação e cálculo das quantidades. |
| `style.css` | Estilização da página. |
| `img/` | Imagens utilizadas no site. |
| `exportar.php` | Geração da página HTML para publicação. |
| `teste.php` | Testes do programa. |

## GitHub Pages

Como o GitHub Pages não executa PHP diretamente, o GitHub Actions gera uma página HTML com o resultado do exemplo inicial. Para alterar os convidados e realizar novos cálculos, execute o projeto em um servidor PHP, como o XAMPP.

## Autor

Steylon Tiago Silva
