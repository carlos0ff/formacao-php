<?php
require __DIR__ . '/../../suporte/bootstrap.php';
pageTitle("03.09 - Formuários e filtros");

/*
 * [ request ] $_REQUEST
 * https://php.net/manual/pt_BR/book.filter.php
 */
section("request", __LINE__);


/*
 * [ post ] $_POST | INPUT_POST | filter_input | filter_var
 */
section("post", __LINE__);


/*
 * [ get ] $_GET | INPUT_GET | filter_input | filter_var
 */
section("get", __LINE__);


/*
 * [ filters ] list | id | var[_array] | input[_array]
 * http://php.net/manual/pt_BR/filter.constants.php
 */
section("filters", __LINE__);
