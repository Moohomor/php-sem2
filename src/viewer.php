<?php

declare(strict_types=1);

blockDirectAccess('viewer.php');

function renderViewer(string $sortType, int $pageNumber): string
{
    $pdo = getDbConnection();
    $perPage = 10;

    $orderBy = match ($sortType) {
        'surname' => 'surname ASC, name ASC, patronymic ASC, id ASC',
        'birth_date' => 'birth_date ASC NULLS LAST, surname ASC, name ASC, id ASC',
        default => 'id ASC',
    };

    $totalCount = (int) $pdo->query('SELECT COUNT(*) FROM contacts')->fetchColumn();
    $totalPages = max(1, (int) ceil($totalCount / $perPage));
    $pageNumber = min(max(1, $pageNumber), $totalPages);
    $offset = ($pageNumber - 1) * $perPage;

    $statement = $pdo->prepare(
        "SELECT surname, name, patronymic, gender, birth_date, phone, address, email, comment
         FROM contacts
         ORDER BY {$orderBy}
         LIMIT :limit OFFSET :offset"
    );
    $statement->bindValue(':limit', $perPage, PDO::PARAM_INT);
    $statement->bindValue(':offset', $offset, PDO::PARAM_INT);
    $statement->execute();
    $contacts = $statement->fetchAll();

    $html = '<section class="panel">';
    $html .= '<h1>Записная книжка</h1>';

    if ($contacts === []) {
        $html .= '<p class="empty-state">Записей пока нет.</p></section>';
        return $html;
    }

    $html .= '
        <div class="table-wrapper">
            <table class="contacts-table">
                <thead>
                    <tr>
                        <th>Фамилия</th>
                        <th>Имя</th>
                        <th>Отчество</th>
                        <th>Пол</th>
                        <th>Дата рождения</th>
                        <th>Телефон</th>
                        <th>Адрес</th>
                        <th>E-mail</th>
                        <th>Комментарий</th>
                    </tr>
                </thead>
                <tbody>
    ';

    foreach ($contacts as $contact) {
        $html .= '<tr>';
        $html .= '<td>' . e($contact['surname']) . '</td>';
        $html .= '<td>' . e($contact['name']) . '</td>';
        $html .= '<td>' . e($contact['patronymic']) . '</td>';
        $html .= '<td>' . e($contact['gender']) . '</td>';
        $html .= '<td>' . e((string) ($contact['birth_date'] ?? '')) . '</td>';
        $html .= '<td>' . e($contact['phone']) . '</td>';
        $html .= '<td>' . e($contact['address']) . '</td>';
        $html .= '<td>' . e($contact['email']) . '</td>';
        $html .= '<td>' . e($contact['comment']) . '</td>';
        $html .= '</tr>';
    }

    $html .= '</tbody></table></div>';

    if ($totalPages > 1) {
        $html .= '<div class="pagination">';
        for ($page = 1; $page <= $totalPages; $page++) {
            $classes = 'pagination-link';
            if ($page === $pageNumber) {
                $classes .= ' active';
            }

            $html .= sprintf(
                '<a class="%s" href="%s">%d</a>',
                e($classes),
                e(buildUrl(['page' => 'view', 'sort' => $sortType, 'p' => $page])),
                $page
            );
        }
        $html .= '</div>';
    }

    $html .= '</section>';

    return $html;
}
