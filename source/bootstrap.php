
<?php


/**
 * Formação PHP | Bootstrap da aplicação.
 *
 * Infraestrutura desenvolvida com auxílio de IA.
 *
 * @package FormacaoPHP
 */

header('Content-Type: text/html; charset=utf-8');

date_default_timezone_set('America/Sao_Paulo');

ini_set('display_errors', '1');
ini_set('html_errors', '1');

error_reporting(E_ALL);

set_error_handler('errorHandler');

/**
 * [ Application Paths ]
 *
 * Define o diretório raiz da Formação PHP.
 */
define('ROOT_PATH', dirname(__DIR__));


/**
 * Formata os nomes dos diretórios dos módulos e aulas.
 *
 * @param string $name Nome original do diretório.
 *
 * @return string Nome formatado para exibição.
 */
function formatTitle(string $name): string
{
    $name = preg_replace('/^(\d+)-(\d+)-/', '$1.$2 — ', $name);
    $name = preg_replace('/^(\d+)-/', '$1 — ', $name);

    return str_replace('-', ' ', $name);
}


/**
 * Escapa caracteres especiais para uma saída HTML segura.
 *
 * @param string $value Conteúdo original.
 *
 * @return string Conteúdo escapado.
 */
function escape(string $value): string
{
    return htmlspecialchars(
        $value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}


/**
 * Localiza automaticamente os módulos e suas respectivas aulas.
 *
 * Percorre recursivamente os diretórios numerados,
 * identificando os arquivos index.php disponíveis.
 *
 * Ignora diretórios de dependências e infraestrutura.
 *
 * @return array<string, array<int, array{title: string, url: string}>>
 */
function getModules(): array
{
    $modules = [];

    $excluded = [
        'vendor',
        'node_modules',
        '.git',
        'source',
        'suporte'
    ];

    foreach (glob(ROOT_PATH . '/*', GLOB_ONLYDIR) ?: [] as $directory) {

        $name = basename($directory);

        if (!preg_match('/^\d+-/', $name)) {
            continue;
        }

        $lessons = [];

        $iterator = new RecursiveIteratorIterator(
            new RecursiveCallbackFilterIterator(
                new RecursiveDirectoryIterator(
                    $directory,
                    FilesystemIterator::SKIP_DOTS
                ),
                static fn ($file) =>
                    !$file->isDir() ||
                    !in_array($file->getFilename(), $excluded, true)
            )
        );

        foreach ($iterator as $file) {

            if (
                !$file->isFile() ||
                $file->getFilename() !== 'index.php'
            ) {
                continue;
            }

            $path = substr(
                $file->getPathname(),
                strlen(ROOT_PATH) + 1
            );

            $lessons[] = [
                'title' => formatTitle(
                    basename(dirname($path))
                ),
                'url' => '/' . implode(
                    '/',
                    array_map('rawurlencode', explode('/', $path))
                )
            ];
        }

        usort(
            $lessons,
            fn ($a, $b) => strnatcasecmp($a['url'], $b['url'])
        );

        $modules[$name] = $lessons;
    }

    uksort($modules, 'strnatcasecmp');

    return $modules;
}


/**
 * Renderiza os recursos visuais compartilhados pelas aulas.
 *
 * Inclui a folha de estilos, favicon, botão de retorno
 * e banner institucional da Formação PHP.
 *
 * @return void
 */
function renderLessonHeader(): void
{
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
}


/**
 * Define o título da página de uma aula.
 *
 * @param string $className Nome da aula.
 *
 * @return void
 */
function pageTitle($className)
{
    $className = escape((string) $className);

    echo "<title>{$className} | Formação PHP</title>";
}


/**
 * Renderiza um separador visual para os exercícios.
 *
 * @param string      $session Nome da seção.
 * @param int         $line    Número da linha.
 * @param string|null $color   Cor opcional do separador.
 *
 * @return void
 */
function section($session, $line, $color = null)
{
    $session = escape((string) $session);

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
 * Manipula os erros encaminhados pelo PHP.
 *
 * @param int    $error   Nível do erro.
 * @param string $message Mensagem do erro.
 * @param string $file    Arquivo de origem.
 * @param int    $line    Número da linha.
 *
 * @return bool Indica se o erro foi tratado.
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

    $message = escape($message);
    $file = escape($file);

    echo <<<HTML

    <div
        class="trigger"
        style="border-color:var(--{$color});color:var(--{$color})"
    >
        [ Linha {$line} ] {$message}
        <small>{$file}</small>
    </div>

    HTML;

    return !$fatal;
}


/**
 * [ Automatic Lesson Initialization ]
 *
 * Renderiza automaticamente o cabeçalho das aulas,
 * preservando a compatibilidade com os módulos existentes.
 *
 * O dashboard principal não recebe esse cabeçalho.
 */
if (
    realpath($_SERVER['SCRIPT_FILENAME'] ?? '') !==
    ROOT_PATH . '/index.php'
) {
    renderLessonHeader();
}
