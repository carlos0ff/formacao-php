<?php
require __DIR__ . '/../../suporte/bootstrap.php';
tituloAula("05.07 - PDOStatement e bind modes");

require __DIR__ . "/../source/autoload.php";

use Source\Database\Connect;

/**
 * [ prepare ] http://php.net/manual/pt_BR/pdo.prepare.php
 */
secaoAula("prepared statement", __LINE__);


/*
 * [ bind value ] http://php.net/manual/pt_BR/pdostatement.bindvalue.php
 *
 */
secaoAula("stmt bind value", __LINE__);


/*
 * [ bind param ] http://php.net/manual/pt_BR/pdostatement.bindparam.php
 */
secaoAula("stmt bind param", __LINE__);


/*
 * [ execute ] http://php.net/manual/pt_BR/pdostatement.execute.php
 */
secaoAula("stmt execute array", __LINE__);


/*
 * [ bind column ] http://php.net/manual/en/pdostatement.bindcolumn.php
 */
secaoAula("bind column", __LINE__);
