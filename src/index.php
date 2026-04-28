<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/menu.php';
require_once __DIR__ . '/viewer.php';
require_once __DIR__ . '/add.php';
require_once __DIR__ . '/edit.php';
require_once __DIR__ . '/delete.php';

$page = getPageParam();
$sort = getSortParam();
$currentPage = getPositiveInt('p', 1);

try {
    $content = match ($page) {
        'add' => renderAddPage(),
        'edit' => renderEditPage(),
        'delete' => renderDeletePage(),
        default => renderViewer($sort, $currentPage),
    };
    $fatalMessage = null;
} catch (Throwable) {
    $content = '';
    $fatalMessage = 'Не удалось подключиться к базе данных или выполнить запрос.';
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Записная книжка</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="page-shell">
        <header class="site-header">
            <div class="header-inner">
                <p class="site-title">Записная книжка</p>
                <?= renderMenu(); ?>
            </div>
        </header>
        <main class="site-main">
            <?php if ($fatalMessage !== null): ?>
                <section class="panel">
                    <?= renderStatusMessage($fatalMessage, 'error'); ?>
                </section>
            <?php else: ?>
                <?= $content; ?>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>
