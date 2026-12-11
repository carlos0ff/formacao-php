<?php
require __DIR__ . '/../../suporte/bootstrap.php';
pageTitle("02.03 - Comandos de saída");

/**
 * [ echo ] https://php.net/manual/pt_BR/function.echo.php
 */
section("echo", __LINE__);

// echo é uma construção da linguagem (não uma função), por isso os parênteses são opcionais
echo "<h1>Olá mundo!</h1>";

// Aspas simples exibem o texto literalmente: a variável NÃO é interpretada
$nome = "Dev Fracassado";
echo '<p>Olá, $nome</p>';

// Aspas duplas interpretam a variável; as chaves deixam claro onde ela começa e termina
echo "<p>Olá, {$nome}</p>";

// O ponto (.) concatena textos e variáveis em uma única saída
$curso = "Formação PHP";
echo "<p>Bem-vindo à " . $curso . ", " . $nome . "!</p>";

// echo aceita vários argumentos separados por vírgula, sem precisar concatenar
echo "<p>", "Vários ", "argumentos ", "com vírgula", "</p>";

// Também é possível exibir expressões: o resultado é calculado antes de ir para a tela
echo "<p>2 + 3 = " . (2 + 3) . "</p>";

// A forma curta (abre com "<?=") equivale a "<?php echo" e é muito usada dentro do HTML
?>

<p>
    Forma curta: <?= $nome; ?> está estudando <?= $curso; ?>
</p>

<?php


/**
 * [ print ] https://php.net/manual/pt_BR/function.print.php
 */
section("print", __LINE__);

// print também é uma construção da linguagem e funciona de forma parecida com o echo
print "<h2>Olá com print!</h2>";

// Diferente do echo, print aceita apenas UM argumento (vírgulas geram erro de sintaxe)
print "<p>Print exibe " . $nome . " usando concatenação</p>";

// As regras de aspas são as mesmas: aspas duplas interpretam a variável
print "<p>Aspas duplas no print: {$curso}</p>";

// print sempre retorna 1, por isso pode ser usado dentro de expressões
$retorno = print "<p>Esta linha foi exibida pelo print</p>";
echo "<p>Valor retornado pelo print: {$retorno}</p>";

// Na prática, echo é um pouco mais usado por aceitar vários argumentos e não ter retorno


/**
 * [ print_r ] https://php.net/manual/pt_BR/function.print-r.php
 */
section("print_r", __LINE__);

// Um array associativo: cada valor é identificado por uma chave
$array = [
    "company" => "Formação PHP",
    "course" => "PHP do zero ao avançado",
    "class" => "Comandos de saída"
];

// echo e print não conseguem exibir arrays (mostram apenas "Array" e um aviso)
// print $array;

// print_r exibe a estrutura do array de forma legível (chaves e valores)
print_r($array);

var_dump($array);

// Com o segundo parâmetro true, print_r RETORNA o texto em vez de exibir;
// assim dá para envolver em <pre> e manter as quebras de linha no navegador
echo "<pre>", print_r($array, true), "</pre>";


/**
 * [ printf ] https://php.net/manual/pt_BR/function.printf.php
 */
section("printf", __LINE__);

// printf usa um modelo com marcadores: cada %s é trocado por uma string, na ordem
$tag = "<span class='tag'>#BoraProgramar!</span>";
$article = "<article><h1>%s</h1><p>%s</p></article>";
$title = "Olá, {$nome}! {$tag}";
$subtitle = "Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the
 industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it
 to make a type specimen book.";

// printf exibe o resultado direto na tela
printf($article, $title, $subtitle);

// sprintf faz a mesma troca, mas RETORNA o texto (útil para guardar em variável)
echo sprintf($article, $title, $subtitle);


/**
 * [ vprintf ] https://php.net/manual/pt_BR/function.vprintf.php
 */
section("vprintf", __LINE__);

// vprintf é igual ao printf, mas recebe os valores em um array (na ordem dos elementos)

$company = "<article><h1>%s</h1><p>Curso <b>%s</b>, aula <b>%s</b></p></article>";

vprintf($company, $array);

// vsprintf é a versão que retorna o texto em vez de exibir
echo vsprintf($company, $array);


/**
 * [ var_dump ] https://php.net/manual/pt_BR/function.var-dump.php
 */
section("var_dump", __LINE__);

// var_dump mostra tipo e tamanho de cada valor: é o comando mais usado para depurar
// Aceita vários argumentos e exibe cada um separadamente
// Com o Xdebug em modo develop, a saída vem formatada em HTML com cores
var_dump(
    $array,
    $nome,
    $retorno
);

var_dump($_SERVER);
