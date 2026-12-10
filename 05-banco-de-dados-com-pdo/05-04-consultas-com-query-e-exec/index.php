<?php
require __DIR__ . '/../../suporte/bootstrap.php';
tituloAula("05.04 - Consultas com query e exec");

require __DIR__ . "/../source/autoload.php";

use Source\Database\Connect;

/*
 * [ insert ] Cadastrar dados.
 * https://mariadb.com/kb/en/library/insert/
 *
 * [ PDO exec ] http://php.net/manual/pt_BR/pdo.exec.php
 * [ PDO query ]http://php.net/manual/pt_BR/pdo.query.php
 */
secaoAula("insert", __LINE__);


/*
 * [ select ] Ler/Consultar dados.
 * https://mariadb.com/kb/en/library/select/
 */
secaoAula("select", __LINE__);


/*
 * [ update ] Atualizar dados.
 * https://mariadb.com/kb/en/library/update/
 */
secaoAula("update", __LINE__);


/*
 * [ delete ] Deletar dados.
 * https://mariadb.com/kb/en/library/delete/
 */
secaoAula("delete", __LINE__);