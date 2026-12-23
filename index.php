
<?php

// Código de navegação gerado com auxílio de IA.

error_reporting(E_ALL);
ini_set('display_errors', '1');

function formatTitle(string $name): string
{
    $name = preg_replace('/^(\d+)-(\d+)-/', '$1.$2 — ', $name);
    $name = preg_replace('/^(\d+)-/', '$1 — ', $name);

    return ucfirst(str_replace('-', ' ', $name));
}

function escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$modules = [];

foreach (glob(__DIR__ . '/*', GLOB_ONLYDIR) ?: [] as $directory) {
    $name = basename($directory);

    if (!preg_match('/^\d+-/', $name)) {
        continue;
    }

    $lessons = [];

    $iterator = new RecursiveIteratorIterator(
        new RecursiveCallbackFilterIterator(
            new RecursiveDirectoryIterator(
                $directory,
                FilesystemIterator::SKIP_DOTS
            ),
            static fn ($file) => !$file->isDir() || !in_array(
                $file->getFilename(),
                ['vendor', 'node_modules', '.git'],
                true
            )
        )
    );

    foreach ($iterator as $file) {
        if ($file->getFilename() !== 'index.php') {
            continue;
        }

        $path = substr(
            $file->getPathname(),
            strlen(__DIR__) + 1
        );

        $lessons[] = [
            'title' => formatTitle(basename(dirname($path))),
            'url' => '/' . implode('/', array_map(
                'rawurlencode',
                explode('/', $path)
            )),
        ];
    }

    usort($lessons, fn ($a, $b) =>
        strnatcasecmp($a['url'], $b['url'])
    );

    $modules[$name] = $lessons;
}

uksort($modules, 'strnatcasecmp');

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Formação PHP</title>

    <link rel="icon" href="/suporte/icone.svg">
    <link rel="stylesheet" href="/suporte/estilo.css">
</head>

<body class="dashboard">>

    <main>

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
                            target="_blank"
                            rel="noopener noreferrer"
                        >
                            <?= escape($lesson['title']) ?>
                            <span>↗</span>
                        </a>

                    <?php endforeach; ?>

                    <?php if (empty($lessons)): ?>

                        <p class="empty">
                            Nenhuma aula disponível.
                        </p>

                    <?php endif; ?>

                </div>

            </details>

        <?php endforeach; ?>

        <?php if (empty($modules)): ?>

            <p>Nenhum módulo encontrado.</p>

        <?php endif; ?>

    </main>

</body>
</html>
