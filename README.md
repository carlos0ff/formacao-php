<p align="center">
  <picture>
    <source media="(prefers-color-scheme: dark)" srcset="./.github/formacao-php-banner-mit-dark.png">
    <img src="./.github/formacao-php-banner-mit.png" alt="Formação PHP: dos fundamentos ao avançado, estudos e exercícios práticos sem uso de IA, licença MIT">
  </picture>
</p>

<p align="center">
  <a href="https://github.com/carlos0ff/formacao-php/stargazers"><img src="https://img.shields.io/github/stars/carlos0ff/formacao-php?style=for-the-badge&color=e3b341&labelColor=1f2328&label=STARS&logo=github" alt="Stars"></a>
  <a href="https://github.com/carlos0ff/formacao-php/network/members"><img src="https://img.shields.io/github/forks/carlos0ff/formacao-php?style=for-the-badge&color=2f81f7&labelColor=1f2328&label=FORKS&logo=git" alt="Forks"></a>
  <a href="https://github.com/carlos0ff/formacao-php/issues"><img src="https://img.shields.io/github/issues/carlos0ff/formacao-php?style=for-the-badge&color=3fb950&labelColor=1f2328&label=ISSUES&logo=github" alt="Issues"></a>
  <a href="./LICENSE"><img src="https://img.shields.io/static/v1?label=LICENSE&message=MIT&style=for-the-badge&color=f0883e&labelColor=1f2328&logo=opensourceinitiative" alt="Licença: MIT"></a>
  <img src="https://img.shields.io/static/v1?label=Linguagem&message=PHP&style=for-the-badge&color=777BB4&labelColor=1f2328&logo=php" alt="Linguagem: PHP">
</p>

# Formação PHP

Repositório dedicado aos estudos de PHP, desde os fundamentos da linguagem até conceitos avançados, com exemplos práticos e exercícios desenvolvidos durante o aprendizado, sem uso de IA.

## Como rodar

Na raiz do projeto, suba o servidor embutido do PHP com o Xdebug em modo `develop` (deixa o `var_dump` formatado):

```bash
php -d xdebug.mode=develop -S 127.0.0.1:8080 -t .
```

Depois abra a aula no navegador, por exemplo: http://127.0.0.1:8080/02-iniciando-do-zero-com-php/02-03-comandos-de-saida/

## Autor 👨‍💻

| [<img src="https://avatars.githubusercontent.com/u/49466705?s=115" width="115" /><br /><sub>@carlos0ff</sub>](https://github.com/carlos0ff) |
|:-:|

## Licença

Distribuído sob a licença [MIT](./LICENSE).

## Estrutura

| Pasta | Conteúdo |
|---|---|
| `suporte/` | Arquivos de apoio usados por todas as aulas (`bootstrap.php`, `estilo.css`, `modelo-aula.php`) |
| `02-iniciando-do-zero-com-php/` | Fundamentos: saída, variáveis, operadores, arrays, controle, funções |
| `03-manipulacao-e-tratamento/` | Strings, arrays, datas, arquivos, formulários, upload, cookies e sessões |
| `04-php-orientado-a-objetos/` | Classes, encapsulamento, herança, interfaces, traits |
| `05-banco-de-dados-com-pdo/` | PDO, transações, statements e modelo de dados |
| `06-seguranca-e-boas-praticas/` | Configurações, sessões, senhas, XSS e CSRF |
| `07-recursos-e-componentes/` | Composer, componentes, views, paginação, rotas |
| `08-projeto-website-com-mvc/` | Projeto final: website com arquitetura MVC |
