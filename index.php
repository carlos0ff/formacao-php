
<?php

declare(strict_types=1);

function formatTitle(string $name): string
{
    $name = preg_replace('/^(\d+)-(\d+)-/', '$1.$2 — ', $name);
    $name = preg_replace('/^(\d+)-/', '$1 — ', $name);
    $name = str_replace('-', ' ', $name);

    return mb_convert_case($name, MB_CASE_TITLE, 'UTF-8');
}

function escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$modules = [];
$totalLessons = 0;

foreach (glob(__DIR__ . '/*', GLOB_ONLYDIR) ?: [] as $directory) {
    $name = basename($directory);

    // Identifica apenas os módulos numerados.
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
            static function ($file): bool {
                return !$file->isDir() || !in_array(
                    $file->getFilename(),
                    ['vendor', 'node_modules', '.git'],
                    true
                );
            }
        )
    );

    foreach ($iterator as $file) {
        if ($file->getFilename() !== 'index.php') {
            continue;
        }

        $path = str_replace(
            DIRECTORY_SEPARATOR,
            '/',
            substr($file->getPathname(), strlen(__DIR__) + 1)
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

    $modules[] = [
        'title' => formatTitle($name),
        'lessons' => $lessons,
    ];

    $totalLessons += count($lessons);
}

usort($modules, fn ($a, $b) =>
    strnatcasecmp($a['title'], $b['title'])
);

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Formação PHP</title>

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
</head>

<body class="min-h-screen bg-slate-950 text-slate-200 antialiased">

    <header class="border-b border-slate-800 bg-slate-900">
        <div class="mx-auto flex max-w-6xl items-center gap-4 px-6 py-6">

            <div class="flex size-14 items-center justify-center rounded-xl bg-indigo-600 font-bold text-white">
                PHP
            </div>

            <div>
                <h1 class="text-2xl font-bold text-white">
                    Formação PHP
                </h1>

                <p class="text-sm text-slate-400">
                    Ambiente de estudos e desenvolvimento
                </p>
            </div>

            <span class="ml-auto hidden rounded-full border border-indigo-500/20 bg-indigo-500/10 px-4 py-2 text-sm text-indigo-400 sm:block">
                PHP <?= escape(PHP_VERSION) ?>
            </span>

        </div>
    </header>

    <main class="mx-auto max-w-6xl space-y-8 px-6 py-8">

        <!-- Estatísticas -->
        <section class="grid grid-cols-2 gap-4 md:grid-cols-3">

            <div class="rounded-xl border border-slate-800 bg-slate-900 p-5">
                <i data-lucide="folder-open" class="mb-3 text-indigo-400"></i>

                <p class="text-sm text-slate-400">Módulos</p>

                <p class="text-3xl font-bold text-white">
                    <?= count($modules) ?>
                </p>
            </div>

            <div class="rounded-xl border border-slate-800 bg-slate-900 p-5">
                <i data-lucide="file-code" class="mb-3 text-indigo-400"></i>

                <p class="text-sm text-slate-400">Aulas disponíveis</p>

                <p class="text-3xl font-bold text-white">
                    <?= $totalLessons ?>
                </p>
            </div>

            <div class="col-span-2 rounded-xl border border-slate-800 bg-slate-900 p-5 md:col-span-1">
                <i data-lucide="server" class="mb-3 text-emerald-400"></i>

                <p class="text-sm text-slate-400">Servidor</p>

                <p class="text-xl font-bold text-emerald-400">
                    Online
                </p>
            </div>

        </section>

        <!-- Pesquisa -->
        <div class="relative">

            <i data-lucide="search"
               class="absolute top-4 left-4 size-5 text-slate-500"></i>

            <input
                id="search"
                type="search"
                placeholder="Pesquisar módulos ou aulas..."
                class="w-full rounded-xl border border-slate-800 bg-slate-900 py-4 pr-4 pl-12 outline-none transition focus:border-indigo-500"
            >

        </div>

        <!-- Módulos -->
        <section id="modules" class="space-y-4">

            <?php foreach ($modules as $index => $module): ?>

                <details
                    class="module group overflow-hidden rounded-xl border border-slate-800 bg-slate-900"
                    data-title="<?= escape($module['title']) ?>"
                    <?= $index === 0 ? 'open' : '' ?>
                >

                    <summary class="flex cursor-pointer list-none items-center gap-4 p-5 transition hover:bg-slate-800">

                        <div class="rounded-lg bg-indigo-500/10 p-3">
                            <i data-lucide="folder-open"
                               class="text-indigo-400"></i>
                        </div>

                        <div class="flex-1">

                            <h2 class="font-semibold text-white">
                                <?= escape($module['title']) ?>
                            </h2>

                            <p class="text-sm text-slate-400">
                                <?= count($module['lessons']) ?> aulas disponíveis
                            </p>

                        </div>

                        <i data-lucide="chevron-down"
                           class="text-slate-500 transition-transform group-open:rotate-180"></i>

                    </summary>

                    <div class="space-y-2 border-t border-slate-800 p-4">

                        <?php foreach ($module['lessons'] as $lesson): ?>

                            <a
                                href="<?= escape($lesson['url']) ?>"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="lesson flex items-center gap-3 rounded-lg border border-slate-800 bg-slate-950 p-4 transition hover:border-indigo-500 hover:bg-indigo-500/5"
                            >

                                <i data-lucide="file-code"
                                   class="size-5 shrink-0 text-indigo-400"></i>

                                <span class="flex-1 text-sm">
                                    <?= escape($lesson['title']) ?>
                                </span>

                                <i data-lucide="arrow-up-right"
                                   class="size-4 text-slate-500"></i>

                            </a>

                        <?php endforeach; ?>

                        <?php if (empty($module['lessons'])): ?>

                            <p class="p-4 text-center text-sm text-slate-500">
                                Nenhuma aula encontrada neste módulo.
                            </p>

                        <?php endif; ?>

                    </div>

                </details>

            <?php endforeach; ?>

        </section>

        <div id="empty" class="hidden py-12 text-center text-slate-500">
            Nenhum resultado encontrado.
        </div>

        <footer class="border-t border-slate-800 py-6 text-center text-sm text-slate-500">
            Formação PHP &copy; <?= date('Y') ?> — Ambiente de desenvolvimento
        </footer>

    </main>

    <script>
        lucide.createIcons();

        const search = document.getElementById('search');
        const modules = document.querySelectorAll('.module');

        const normalize = value => value
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .toLowerCase();

        search.addEventListener('input', () => {
            const query = normalize(search.value.trim());
            let results = 0;

            modules.forEach((module, index) => {
                const moduleMatches = normalize(
                    module.dataset.title
                ).includes(query);

                let lessonMatches = false;

                module.querySelectorAll('.lesson').forEach(lesson => {
                    const matches = moduleMatches ||
                        normalize(lesson.textContent).includes(query);

                    lesson.classList.toggle('hidden', !matches);

                    if (matches) lessonMatches = true;
                });

                const visible = moduleMatches || lessonMatches;

                module.classList.toggle('hidden', !visible);
                module.open = query ? visible : index === 0;

                if (visible) results++;
            });

            document.getElementById('empty')
                .classList.toggle('hidden', results > 0);
        });
    </script>

</body>
</html>
