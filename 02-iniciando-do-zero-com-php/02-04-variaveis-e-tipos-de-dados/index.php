<?php
require __DIR__ . '/../../source/bootstrap.php';
pageTitle("02.04 - Variáveis e tipos de dados");

/**
 * [tipos de dados] https://php.net/manual/pt_BR/language.types.php
 * [ variáveis ] https://php.net/manual/pt_BR/language.variables.php
 */
section("variáveis", __LINE__);

$userFirstName = "Robson";
$userLastName = "Leite";
echo "<h3>{$userFirstName} {$userLastName}</h3>";

$user_first_name = $userFirstName;
$user_last_name = $userLastName;
echo "<h3>{$user_first_name} {$user_last_name}</h3>";

$userAge = "32";
echo "<p>{$userFirstName} {$userLastName} <span class='tag'>tem {$userAge}</span></p>";

$userEmail = "<p>cursos@upinside.com.br</p>";
echo $userEmail;

//variável variável
$company = "UpInside";
$$company = "Treinamentos";
echo "<h3>{$company} {$UpInside}</h3>";


$calcA = 10;
$calcB = 20;
//$calcB = $calcA;
$calcB = &$calcA;
$calcB = 50;

var_dump([
    "a" => $calcA,
    "b" => $calcB
]);


/**
 * [ tipo boleano ] true | false
 */
section("tipo boleano", __LINE__);

$true = true;
$false = false;

var_dump($true, $false);

$bestAge = ($userAge > 50);
var_dump($bestAge);

$a = 0;
$b = 0.0;
$c = "";
$d = [];
$e = null;

var_dump($a, $b, $c, $d, $e);

if ($a || $b || $c || $d || $e) {
    var_dump(true);
} else {
    var_dump(false);
}

/**
 * [ tipo callback ] call | closure
 */
section("tipo callback", __LINE__);

$call = function (string $name)
{
    echo "Olá, {$name}";
};


var_dump($call);

/**
 * [ outros tipos ] string | array | objeto | numérico | null
 */
section("outros tipos", __LINE__);


$string = "Olá Mundo";
$array = [$string];
$object = new StdClass();
$object->hello = $string;
$null = null;
$int = 12132;
$float = 1.23213;

var_dump([
    $string,
    $array,
    $object,
    $null,
    $int,
    $float
]);
