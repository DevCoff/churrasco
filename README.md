# Churrasco Steylon Tiago Silva

Atividade prática final do curso PHP com MySQL - RD.

O programa permite alterar uma lista de 30 convidados (adultos ou crianças), selecionar de 10 a 20 produtos e calcular as quantidades de alimentos e bebidas para comprar. As porções são estimativas por pessoa, definidas no arquivo dados.php. A lista inicial contém nomes fictícios.

## Como executar no Windows com XAMPP

1. Extraia os arquivos, mantendo a pasta img.
2. Coloque a pasta do projeto com o nome `churrasco` em `C:\xampp\htdocs\churrasco`.
3. Abra o XAMPP Control Panel e inicie o Apache.
4. No navegador, acesse `http://localhost/churrasco/` (se o Apache estiver em outra porta, informe-a no endereço).
5. Escolha os produtos, altere os convidados se desejar e clique em **Calcular lista de compras**.

Não abra o index.php diretamente como arquivo: ele precisa ser executado pelo servidor PHP. O MySQL não é necessário nesta atividade.

Alternativa com PHP instalado: dentro da pasta do projeto, execute `php -S localhost:8000` e acesse `http://localhost:8000`.

## Como funciona

- `dados.php`: catálogo com 20 produtos, porções e 30 convidados.
- `index.php`: formulário, validação, cálculo, resultado em HTML.
- `style.css`: aparência e versão para impressão.
- `img/churrasco.png`: imagens ilustrativas.
- `exportar.php`: gera o HTML de exemplo para o GitHub Pages.
- `teste.php`: verifica quatro situações do programa.

Para cada item:

`Quantidade = porção de adulto × número de adultos + porção de criança × número de crianças`.

A compra aparece em kg ou litros, conforme o produto. O cálculo não arredonda para pacotes; faça esse ajuste conforme a embalagem disponível. As porções são estimativas próprias para o exemplo, não uma recomendação técnica de alimentação.

### Exemplo inicial

20 adultos, 10 crianças, 12 produtos selecionados.

- Sólidos: 17,25 kg.
- Líquidos: 27 L.
- Por adulto: 690 g e 950 ml.
- Por criança: 345 g e 800 ml.

## Como publicar no GitHub Pages

O GitHub Pages não executa PHP. O fluxo incluído usa o PHP no GitHub Actions para gerar uma página HTML estática com a lista inicial e publica essa página. O formulário interativo funciona com um servidor PHP, como o XAMPP. O código continua disponível no repositório.

1. Crie um repositório no GitHub, por exemplo `churrasco`.
2. Envie o conteúdo desta pasta para a raiz da branch `main`, incluindo a pasta oculta `.github/workflows`. O arquivo `index.php` deve ficar diretamente na raiz.
3. Em **Settings > Pages > Build and deployment > Source**, selecione **GitHub Actions**.
4. Abra a aba **Actions**, selecione o fluxo **Publicar página de resultados** e execute-o manualmente se necessário.
5. Após o fluxo concluir com sucesso, copie a URL exibida na aba Pages. O formato costuma ser `https://SEU-USUARIO.github.io/churrasco/`.

A página publicada mostra somente os dados de exemplo, gerados pelo PHP, sem formulário ou cálculo ao vivo. Para demonstrar o formulário e os cálculos em funcionamento ao professor, use o XAMPP e grave o vídeo. Caso o professor exija o formulário funcional por um link público, será necessária uma hospedagem compatível com PHP.

**Privacidade:** o projeto usa nomes fictícios e não contém CPF. Não coloque o documento acadêmico com CPF em repositório público.

## Testes

Se tiver o PHP no PATH, execute:

```bash
php -l dados.php
php -l index.php
php -l exportar.php
php -l teste.php
php teste.php exemplo
php teste.php formulario
php teste.php alterado
php teste.php invalido
```

No Windows, caso o PHP do XAMPP não esteja no PATH, utilize `C:\xampp\php\php.exe` em vez de `php`.

Esses testes também são executados antes da publicação pelo GitHub Actions.

## Entrega

1. Grave o programa funcionando (abra o formulário, altere uma escolha, calcule e mostre a lista final).
2. Envie o vídeo para um serviço que permita compartilhamento por link.
3. No documento da atividade, preencha os links do repositório, da página e do vídeo.
4. Anexe o código-fonte conforme o formato aceito pelo portal.

A versão local e a publicada usarão apenas dados fictícios.
