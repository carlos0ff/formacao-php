
<body class="min-h-screen bg-[#F5F6FA] font-mono text-[#151515] antialiased">

    <main class="mx-auto max-w-5xl space-y-4 px-6 py-10">

        <?php foreach ($modules as $index => $module): ?>

            <details
                class="group"
                <?= $index === 0 ? 'open' : '' ?>
            >

                <summary class="flex cursor-pointer list-none items-center gap-3 rounded-sm bg-[#1B214D] px-4 py-3 text-sm text-white transition hover:bg-[#282F63]">

                    <i data-lucide="folder"
                       class="size-4 shrink-0"></i>

                    <span class="flex-1">
                        <?= escape($module['title']) ?>
                    </span>

                    <i data-lucide="chevron-down"
                       class="size-4 transition-transform group-open:rotate-180"></i>

                </summary>

                <div class="space-y-3 py-5">

                    <?php foreach ($module['lessons'] as $lesson): ?>

                        <a
                            href="<?= escape($lesson['url']) ?>"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="flex items-center gap-3 border-l-4 border-[#3434E8] px-3 py-2 text-sm transition hover:bg-[#E8EAF5] hover:text-[#3434E8]"
                        >

                            <i data-lucide="file-code"
                               class="size-4 shrink-0 text-[#1B214D]"></i>

                            <span class="flex-1">
                                <?= escape($lesson['title']) ?>
                            </span>

                            <i data-lucide="arrow-up-right"
                               class="size-4 text-[#1B214D]"></i>

                        </a>

                    <?php endforeach; ?>

                    <?php if (empty($module['lessons'])): ?>

                        <p class="border-l-4 border-[#3434E8] px-3 text-sm text-gray-500">
                            Nenhuma aula disponível.
                        </p>

                    <?php endif; ?>

                </div>

            </details>

        <?php endforeach; ?>

    </main>

    <script>
        lucide.createIcons();
    </script>

</body>
