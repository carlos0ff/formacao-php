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
$nome = "Carlos";
echo '<p>Aspas simples: Olá, $nome</p>';

// Aspas duplas interpretam a variável; as chaves deixam claro onde ela começa e termina
echo "<p>Aspas duplas: Olá, {$nome}</p>";

// O ponto (.) concatena textos e variáveis em uma única saída
$curso = "Formação PHP";
echo "<p>Bem-vindo à " . $curso . ", " . $nome . "!</p>";

// echo aceita vários argumentos separados por vírgula, sem precisar concatenar
echo "<p>", "Vários ", "argumentos ", "com vírgula", "</p>";

// Também é possível exibir expressões: o resultado é calculado antes de ir para a tela
echo "<p>2 + 3 = " . (2 + 3) . "</p>";

// A forma curta (abre com "<?=") equivale a "<?php echo" e é muito usada dentro do HTML
?>
<p>Forma curta: <?= $nome; ?> está estudando <?= $curso; ?></p>
<?php


/**
 * [ print ] https://php.net/manual/pt_BR/function.print.php
 */
section("print", __LINE__);


/**
 * [ print_r ] https://php.net/manual/pt_BR/function.print-r.php
 */
section("print_r", __LINE__);


/**
 * [ printf ] https://php.net/manual/pt_BR/function.printf.php
 */
section("printf", __LINE__);


/**
 * [ vprintf ] https://php.net/manual/pt_BR/function.vprintf.php
 */
section("vprintf", __LINE__);


/**
 * [ var_dump ] https://php.net/manual/pt_BR/function.var-dump.php
 */
section("var_dump", __LINE__);