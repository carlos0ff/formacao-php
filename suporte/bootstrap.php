<?php
/**
 * Formação PHP | Arquivo de apoio carregado por todas as aulas
 *
 * Document content and charset
 */
header("Content-Type: text/html; charset=utf-8");


/**
 * [ PHP Basic Config ] Configurações basicas do sistema
 * Configura o timezone da aplicação
 * Define a função para output de erros.
 */
date_default_timezone_set("America/Sao_Paulo");
set_error_handler("errorHandler");

/**
 * [ php config ] Altera modo de erro e exibição do var_dump.
 * display_errors: Erros devem ser exibidos.
 * error_reporting: Todos os tipos de erros
 * html_errors: Ativa a saída em HTML, usada pelo Xdebug para estilizar o var_dump.
 * O Xdebug precisa estar em modo develop (xdebug.mode=develop) ao iniciar o servidor.
 */
ini_set("display_errors", 1);
ini_set("error_reporting", E_ALL);
ini_set("html_errors", 1);

/**
 * [ interface ] Estilo, ícone e banner (versão SVG do banner do README, sem fundo)
 */
echo "<link rel='stylesheet' href='../../suporte/estilo.css'/>",
"<link rel='icon' href='../../suporte/icone.svg'/>",
"<img class='logo' src='../../suporte/banner.svg' alt='Formação PHP: dos fundamentos ao avançado'/>";


/**
 * [ Title Function ] Cria o título do arquivo para o browser
 */
function pageTitle($className)
{
    echo "<title>{$className} | Formação PHP</title>";
}


/**
 * [ Debug session ] Cria uma linha de sessão para exemplos
 * @var $color = red | green | yellow | blue
 * @var line = __LINE__
 */
function section($session, $line, $color = null)
{
    $line = (!empty($line) ? " <span class='line-session'>| Linha {$line}</span>" : "");
    $session = (!empty($session) ? "[ {$session}{$line} ]" : "");
    $color = (!empty($color) ? "var(--{$color})" : "");
    echo "<div class='code line' style='background-color: {$color}'>{$session}</div>";
}


/**
 * [ Default errors ] Função para exibir erros do PHP
 */
function errorHandler($error, $message, $file, $line)
{
    $color = ($error == E_USER_ERROR ? "red" : "yellow");
    echo "<div class='trigger' style='border-color: var(--{$color}); color:var(--{$color});'>[ Linha {$line} ] {$message}<small>{$file}</small></div>";
}
