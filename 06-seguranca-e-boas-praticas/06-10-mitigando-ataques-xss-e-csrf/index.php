<?php
require __DIR__ . '/../../suporte/bootstrap.php';
pageTitle("06.10 - Mitigando ataques XSS e CSRF");

require __DIR__ . "/../source/autoload.php";

/*
 * [ XSS ] Cross-site Scripting
 * https://pt.wikipedia.org/wiki/Cross-site_scripting
 */
section("xxs", __LINE__);


/*
 * [ CSRF ] Cross-Site Request Forgery
 * https://pt.wikipedia.org/wiki/Cross-site_request_forgery
 */
section("csrf", __LINE__);


/*
 * [ form ]
 */
section("form", __LINE__);

require __DIR__ . "/form.php";