<?php
require __DIR__ . '/../../suporte/bootstrap.php';
tituloAula("04.10 - Fundamentos da abstração");

require __DIR__ . "/source/autoload.php";

/*
 * [ superclass ] É uma classe criada como modelo e regra para ser herdada por outras classes,
 * mas nunca para ser instanciada por um objeto.
 */
secaoAula("superclass", __LINE__);


/*
 * [ especialização ] É uma classe filha que implementa a superclasse e se especializa
 * com suas prórpias rotinas
 */
secaoAula("especialização.a", __LINE__);


/*
 * [ especialização ] É uma classe filha que implementa a superclass e se especializa
 * com suas prórpias rotinas
 */
secaoAula("especialização.b", __LINE__);