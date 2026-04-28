<?php

declare(strict_types=1);

blockDirectAccess('delete.php');

function renderDeletePage(): string
{
    $message = null;
    $messageType = 'success';

    $deleteId = getPositiveInt('delete_id', 0);
    if ($deleteId > 0) {
        try {
            $pdo = getDbConnection();
            $select = $pdo->prepare('SELECT surname FROM contacts WHERE id = :id');
            $select->execute([':id' => $deleteId]);
            $contact = $select->fetch();

            if ($contact !== false) {
                $delete = $pdo->prepare('DELETE FROM contacts WHERE id = :id');
                $delete->execute([':id' => $deleteId]);
                $message = 'Запись с фамилией ' . $contact['surname'] . ' удалена';
            } else {
                $message = 'Ошибка: запись не найдена';
                $messageType = 'error';
            }
        } catch (Throwable) {
            $message = 'Ошибка: запись не удалена';
            $messageType = 'error';
        }
    }

    $contacts = getContactsForSelection();

    $html = '<section class="panel">';
    $html .= '<h1>Удаление записи</h1>';
    $html .= renderStatusMessage($message, $messageType);

    if ($contacts === []) {
        $html .= '<p class="empty-state">Нет записей для удаления.</p></section>';
        return $html;
    }

    $html .= '<div class="selection-list selection-list-delete">';

    foreach ($contacts as $contact) {
        $html .= sprintf(
            '<a class="selection-link" href="%s">%s</a>',
            e(buildUrl(['page' => 'delete', 'delete_id' => (int) $contact['id']])),
            e(formatSurnameWithInitials($contact))
        );
    }

    $html .= '</div></section>';

    return $html;
}
