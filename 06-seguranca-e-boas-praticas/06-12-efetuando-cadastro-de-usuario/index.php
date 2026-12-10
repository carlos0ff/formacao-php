<?php
require __DIR__ . '/../../suporte/bootstrap.php';
tituloAula("06.12 - Efetuando cadastro de usuário");

require __DIR__ . "/../source/autoload.php";

/*
 * [ register ] Uma rotina de cadastro blindada contra ataques XSS e CSRF.
 */
secaoAula("register", __LINE__);