<?php
require __DIR__ . '/../../suporte/bootstrap.php';
tituloAula("04.08 - Herança e polimorfismo");

require __DIR__ . "/source/autoload.php";

/*
 * [ classe pai ] Uma classe que define o modelo base da estrutura da herança
 * http://php.net/manual/pt_BR/language.oop5.inheritance.php
 */
secaoAula("classe pai", __LINE__);


/*
 * [ classe filha ] Uma classe que herda a classe pai e especializa seuas rotinas
 */
secaoAula("classe filha", __LINE__);


/*
 * [ polimorfismo ] Uma classe filha que tem métodos iguais (mesmo nome e argumentos) a class
 * pai, mas altera o comportamento desses métodos para se especializar
 */
secaoAula("polimorfismo", __LINE__);

