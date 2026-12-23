
<?php

/**
 * Formação PHP | Bootstrap das aulas.
 *
 * Centraliza as configurações do PHP, tratamento de erros,
 * recursos visuais, navegação e funções auxiliares utilizadas
 * nos módulos da formação.
 *
 * A infraestrutura visual e de navegação foi desenvolvida
 * com auxílio de inteligência artificial.
 *
 * @package FormacaoPHP
 */


/**
 * [ PHP Basic Config ]
 *
 * Define o conjunto de caracteres da resposta HTTP,
 * o fuso horário da aplicação e a função responsável
 * pelo tratamento personalizado de erros.
 */
header('Content-Type: text/html; charset=utf-8');

date_default_timezone_set('America/Sao_Paulo');

set_error_handler('errorHandler');


/**
 * [ PHP Debug Config ]
 *
 * Configura o ambiente de desenvolvimento para exibir
 * todos os erros, avisos e notificações do PHP.
 *
 * display_errors: habilita a exibição de erros.
 * html_errors: habilita a formatação HTML dos erros.
 * E_ALL: habilita todos os níveis de notificação.
 *
 * A formatação avançada do var_dump() depende do Xdebug
 * instalado e configurado com xdebug.mode=develop.
 */
ini_set('display_errors', '1');
ini_set('html_errors', '1');

error_reporting(E_ALL);


/**
 * [ Interface ]
 *
 * Carrega os recursos visuais compartilhados pelas aulas:
 *
 * - Folha de estilos global.
 * - Ícone de identificação da página.
 * - Botão de retorno ao dashboard.
 * - Banner da Formação PHP.
 *
 * Os caminhos são relativos à raiz do servidor web.
 *
 * Código de navegação gerado com auxílio de IA.
 */
echo <<<'HTML'

<link rel="stylesheet" href="/source/estilo.css">
<link rel="icon" href="/source/icone.svg" type="image/svg+xml">

<nav class="lesson-navigation">

    <a href="/" class="btn-back">

        <svg
            xmlns="http://www.w3.org/2000/svg"
            width="16"
            height="16"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            stroke-linecap="round"
            stroke-linejoin="round"
            aria-hidden="true"
        >
            <path d="m12 19-7-7 7-7"/>
            <path d="M19 12H5"/>
        </svg>

        Voltar

    </a>

</nav>

<img
    class="logo"
    src="/source/banner.svg"
    alt="Formação PHP: dos fundamentos ao avançado"
>

HTML;


/**
 * [ Title Function ]
 *
 * Define o título da aula exibido na aba do navegador,
 * acrescentando o nome da Formação PHP.
 *
 * Utiliza htmlspecialchars() para proteger a saída HTML
 * contra a interpretação de caracteres especiais.
 *
 * @param string $className Nome ou identificação da aula.
 *
 * @return void
 */
function pageTitle($className)
{
    $className = htmlspecialchars(
        (string) $className,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );

    echo "<title>{$className} | Formação PHP</title>";
}


/**
 * [ Debug Session ]
 *
 * Cria um separador visual para organizar os exemplos
 * e exercícios apresentados durante as aulas.
 *
 * Exibe o nome da seção, o número da linha correspondente
 * no código-fonte e uma cor de destaque opcional.
 *
 * As cores disponíveis são definidas pelas variáveis
 * CSS globais no arquivo source/estilo.css.
 *
 * @param string      $session Nome da seção.
 * @param int         $line    Número da linha (__LINE__).
 * @param string|null $color   Cor opcional da seção:
 *                             red, green, yellow ou blue.
 *
 * @return void
 */
function section($session, $line, $color = null)
{
    $session = htmlspecialchars(
        (string) $session,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );

    $line = $line
        ? " <span class='line-session'>| Linha " . (int) $line . '</span>'
        : '';

    $session = $session !== ''
        ? "[ {$session}{$line} ]"
        : '';

    $style = in_array(
        $color,
        ['red', 'green', 'yellow', 'blue'],
        true
    )
        ? "style='background-color: var(--{$color})'"
        : '';

    echo "<div class='code line' {$style}>{$session}</div>";
}


/**
 * [ Default Error Handler ]
 *
 * Manipula os erros do PHP encaminhados ao manipulador
 * personalizado registrado por set_error_handler().
 *
 * Verifica se o nível do erro está habilitado e apresenta
 * uma mensagem formatada contendo sua descrição, arquivo
 * de origem e número da linha.
 *
 * Utiliza vermelho para erros críticos tratados pela função
 * e amarelo para os demais erros e avisos.
 *
 * @param int    $error   Código ou nível do erro.
 * @param string $message Mensagem descritiva do erro.
 * @param string $file    Caminho do arquivo de origem.
 * @param int    $line    Número da linha onde ocorreu o erro.
 *
 * @return bool True quando o erro foi tratado pela função;
 *              false para encaminhá-lo ao manipulador
 *              padrão do PHP.
 *
 * @see set_error_handler()
 * @see error_reporting()
 * @see htmlspecialchars()
 */
function errorHandler($error, $message, $file, $line)
{
    if (!(error_reporting() & $error)) {
        return false;
    }

    $fatal = in_array(
        $error,
        [E_USER_ERROR, E_RECOVERABLE_ERROR],
        true
    );

    $color = $fatal ? 'red' : 'yellow';

    $message = htmlspecialchars(
        $message,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );

    $file = htmlspecialchars(
        $file,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );

    echo <<<HTML

    <div
        class="trigger"
        style="border-color: var(--{$color}); color: var(--{$color})"
    >
        [ Linha {$line} ] {$message}
        <small>{$file}</small>
    </div>

    HTML;

    return !$fatal;
}
