
<?php


require_once __DIR__ . '/source/bootstrap.php';

$modules = getModules();

?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1"
    >

    <title>Formação PHP</title>

    <link rel="icon" href="/source/icone.svg">
    <link rel="stylesheet" href="/source/estilo.css">

</head>

<body class="dashboard">

    <main>
        <img class="logo" src="/source/php-developer-elefante.png" width="1536" height="1024" alt="PHP Developer">

        <?php foreach ($modules as $name => $lessons): ?>

            <details>

                <summary>
                    <?= escape(formatTitle($name)) ?>
                </summary>

                <div class="lessons">

                    <?php foreach ($lessons as $lesson): ?>

                        <a
                            class="lesson"
                            href="<?= escape($lesson['url']) ?>"
                        >
                            <?= escape($lesson['title']) ?>

                            <span aria-hidden="true">↗</span>
                        </a>

                    <?php endforeach; ?>

                    <?php if (!$lessons): ?>

                        <p class="empty">
                            Nenhuma aula disponível.
                        </p>

                    <?php endif; ?>

                </div>

            </details>

        <?php endforeach; ?>

        <?php if (!$modules): ?>

            <p class="empty">
                Nenhum módulo encontrado.
            </p>

        <?php endif; ?>

    </main>

</body>

</html>
