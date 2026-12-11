<?php
require __DIR__ . '/../../suporte/bootstrap.php';
pageTitle("06.05 - Uma única interface de erros");

require __DIR__ . "/../source/autoload.php";

/*
 * [ message class ] Uma classe padrão para reportar ao usuário
 */
section("message class", __LINE__);


/*
 * [ message types ] Métodos para cada tipo de mensagem
 */
section("message types", __LINE__);


/*
 * [ json message ] Mudando o padrão de retorno
 */
section("json message", __LINE__);


/*
 * [ flash message ] Uma mensagem via sessão para refresh de navegação
 */
section("flash message", __LINE__);


