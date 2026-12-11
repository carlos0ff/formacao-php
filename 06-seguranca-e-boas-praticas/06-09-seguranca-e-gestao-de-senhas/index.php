<?php
require __DIR__ . '/../../suporte/bootstrap.php';
pageTitle("06.09 - Segurança e gestão de senhas");

require __DIR__ . "/../source/autoload.php";

/*
 * [ password hashing ] Uma API PHP para gerenciamento de senhas de modo seguro.
 */
section("password hashing", __LINE__);


/*
 * [ password saving ] Rotina de cadastro/atualização de senha
 */
section("password saving", __LINE__);


/*
 * [ password verify ] Rotina de vetificação de senha
 */
section("password verify", __LINE__);


/*
 * [ password handler ] Sintetizando uso de senhas
 */
section("password handler", __LINE__);
