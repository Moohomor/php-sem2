<?php

declare(strict_types=1);

blockDirectAccess('menu.php');

function renderMenu(): string
{
    $page = getPageParam();
    $sort = getSortParam();

    $mainItems = [
        'view' => 'Просмотр',
        'add' => 'Добавление записи',
        'edit' => 'Редактирование записи',
        'delete' => 'Удаление записи',
    ];

    $html = '<nav class="main-menu">';

    foreach ($mainItems as $itemPage => $label) {
        $classes = 'button menu-button';
        if ($page === $itemPage) {
            $classes .= ' active';
        }

        $html .= sprintf(
            '<a class="%s" href="%s">%s</a>',
            e($classes),
            e(buildUrl(['page' => $itemPage])),
            e($label)
        );
    }

    $html .= '</nav>';

    if ($page !== 'view') {
        return $html;
    }

    $sortItems = [
        'created' => 'По добавлению',
        'surname' => 'По фамилии',
        'birth_date' => 'По дате рождения',
    ];

    $html .= '<nav class="sub-menu">';

    foreach ($sortItems as $itemSort => $label) {
        $classes = 'button submenu-button';
        if ($sort === $itemSort) {
            $classes .= ' active';
        }

        $html .= sprintf(
            '<a class="%s" href="%s">%s</a>',
            e($classes),
            e(buildUrl(['page' => 'view', 'sort' => $itemSort, 'p' => 1])),
            e($label)
        );
    }

    $html .= '</nav>';

    return $html;
}
