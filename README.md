<p align="center">
  <img src="./.github/formacao-php-banner.svg" width="100%" alt="Formação PHP — Dos fundamentos ao projeto MVC">
</p>

<p align="center">
  <a href="https://github.com/carlos0ff/formacao-php/stargazers"><img src="https://img.shields.io/github/stars/carlos0ff/formacao-php?style=for-the-badge&color=e3b341&labelColor=1f2328&label=STARS&logo=github" alt="Stars"></a>
  <a href="https://github.com/carlos0ff/formacao-php/network/members"><img src="https://img.shields.io/github/forks/carlos0ff/formacao-php?style=for-the-badge&color=2f81f7&labelColor=1f2328&label=FORKS&logo=git&logoColor=F05032" alt="Forks"></a>
  <a href="https://github.com/carlos0ff/formacao-php/issues"><img src="https://img.shields.io/github/issues/carlos0ff/formacao-php?style=for-the-badge&color=3fb950&labelColor=1f2328&label=ISSUES&logo=github" alt="Issues"></a>
  <a href="./LICENSE"><img src="https://img.shields.io/static/v1?label=LICENSE&message=MIT&style=for-the-badge&color=f0883e&labelColor=1f2328&logo=opensourceinitiative" alt="Licença: MIT"></a>
  <img src="https://img.shields.io/static/v1?label=Linguagem&message=PHP&style=for-the-badge&color=777BB4&labelColor=1f2328&logo=php" alt="Linguagem: PHP">
</p>

<p align="center">
  <img src="https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP">
  <img src="https://img.shields.io/badge/Composer-785437?style=for-the-badge&logo=composer&logoColor=white" alt="Composer">
  <img src="https://img.shields.io/badge/PDO-384975?style=for-the-badge&logo=php&logoColor=white" alt="PDO">
  <img src="https://img.shields.io/badge/Xdebug-176690?style=for-the-badge&logo=php&logoColor=white" alt="Xdebug">
  <img src="https://img.shields.io/badge/HTML5-D84723?style=for-the-badge&logo=html5&logoColor=white" alt="HTML5">
  <img src="https://img.shields.io/badge/CSS-663399?style=for-the-badge&logo=css&logoColor=white" alt="CSS">
</p>

<p align="center">
  <a href="#primeira-aula">Primeira aula</a> ·
  <a href="#trilha-de-estudos">Trilha de estudos</a> ·
  <a href="#arquivos-de-apoio">Arquivos de apoio</a> ·
  <a href="#autor">Autor</a> ·
  <a href="#licença">Licença</a>
</p>

O **Formação PHP** reúne meus estudos da linguagem, dos primeiros comandos de saída à construção de um site com arquitetura MVC. Desenvolvo os exercícios para praticar a escrita, a leitura e a depuração do código.

> **Uso de IA** — Desenvolvo o código do projeto sem IA. Usei IA para criar as imagens e editar este README.

## Primeira aula

Para experimentar a aula de [comandos de saída](./02-iniciando-do-zero-com-php/02-03-comandos-de-saida/index.php), tenha Git e PHP com suporte à linha de comando instalados. Confira a versão do PHP e inicie o servidor local.

```bash
git clone https://github.com/carlos0ff/formacao-php.git
cd formacao-php
php --version
php -S 127.0.0.1:8080 -t .
```

Abra [a aula 02.03 no navegador](http://127.0.0.1:8080/02-iniciando-do-zero-com-php/02-03-comandos-de-saida/). Localize o primeiro `echo` no arquivo `index.php`, altere o texto e recarregue a página para conferir o resultado.

### Usar o Xdebug

Se tiver a extensão instalada, encerre o servidor com `Ctrl+C` e use o comando abaixo para visualizar a saída formatada de `var_dump()`.

```bash
php -d xdebug.mode=develop -S 127.0.0.1:8080 -t .
```

## Trilha de estudos

| Módulo | Conteúdo | Diretório |
| --- | --- | --- |
| 02 · Fundamentos | Saída, variáveis, operadores, arrays, controle, funções | `02-iniciando-do-zero-com-php/` |
| 03 · Manipulação de dados | Strings, arrays, datas, arquivos, formulários, upload, cookies e sessões | `03-manipulacao-e-tratamento/` |
| 04 · Orientação a objetos | Classes, encapsulamento, herança, interfaces, traits | `04-php-orientado-a-objetos/` |
| 05 · Banco de dados | PDO, transações, statements e modelo de dados | `05-banco-de-dados-com-pdo/` |
| 06 · Segurança | Configurações, sessões, senhas, XSS e CSRF | `06-seguranca-e-boas-praticas/` |
| 07 · Componentes | Composer, componentes, views, paginação, rotas | `07-recursos-e-componentes/` |
| 08 · Projeto final | Website com arquitetura MVC | `08-projeto-website-com-mvc/` |

## Arquivos de apoio

A pasta [`suporte/`](./suporte) reúne os recursos compartilhados pelas aulas. O [`bootstrap.php`](./suporte/bootstrap.php) configura o ambiente, o `estilo.css` define a apresentação e o `modelo-aula.php` serve de ponto de partida para novos exercícios.

## Autor

| [<img src="https://avatars.githubusercontent.com/u/49466705?s=115" width="115" /><br /><sub>@carlos0ff</sub>](https://github.com/carlos0ff) |
|:-:|

## Licença

Distribuído sob a licença [MIT](./LICENSE).
