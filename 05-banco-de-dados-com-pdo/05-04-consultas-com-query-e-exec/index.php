<?php
require __DIR__ . '/../../suporte/bootstrap.php';
pageTitle("05.04 - Consultas com query e exec");

require __DIR__ . "/../source/autoload.php";

use Source\Database\Connect;

/*
 * [ insert ] Cadastrar dados.
 * https://mariadb.com/kb/en/library/insert/
 *
 * [ PDO exec ] http://php.net/manual/pt_BR/pdo.exec.php
 * [ PDO query ]http://php.net/manual/pt_BR/pdo.query.php
 */
section("insert", __LINE__);


/*
 * [ select ] Ler/Consultar dados.
 * https://mariadb.com/kb/en/library/select/
 */
section("select", __LINE__);


/*
 * [ update ] Atualizar dados.
 * https://mariadb.com/kb/en/library/update/
 */
section("update", __LINE__);


/*
 * [ delete ] Deletar dados.
 * https://mariadb.com/kb/en/library/delete/
 */
section("delete", __LINE__);