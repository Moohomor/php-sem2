<?php

declare(strict_types=1);

blockDirectAccess('edit.php');

function renderEditPage(): string
{
    $contacts = getContactsForSelection();
    $html = '<section class="panel">';
    $html .= '<h1>Редактирование записи</h1>';

    if ($contacts === []) {
        $html .= '<p class="empty-state">Нет записей для редактирования.</p></section>';
        return $html;
    }

    $selectedId = getPositiveInt('contact_id', (int) $contacts[0]['id']);
    $selectedContact = $contacts[0];

    foreach ($contacts as $contact) {
        if ((int) $contact['id'] === $selectedId) {
            $selectedContact = $contact;
            break;
        }
    }

    $message = null;
    $messageType = 'success';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $data = getFormData($_POST);
        $validationError = validateContactData($data);

        if ($validationError !== null) {
            $message = 'Ошибка: запись не обновлена';
            $messageType = 'error';
            $selectedContact = array_merge($selectedContact, $data);
        } else {
            try {
                $pdo = getDbConnection();
                $statement = $pdo->prepare(
                    'UPDATE contacts
                     SET surname = :surname,
                         name = :name,
                         patronymic = :patronymic,
                         gender = :gender,
                         birth_date = :birth_date,
                         phone = :phone,
                         address = :address,
                         email = :email,
                         comment = :comment
                     WHERE id = :id'
                );
                $statement->execute([
                    ':surname' => $data['surname'],
                    ':name' => $data['name'],
                    ':patronymic' => $data['patronymic'],
                    ':gender' => $data['gender'],
                    ':birth_date' => $data['birth_date'] !== '' ? $data['birth_date'] : null,
                    ':phone' => $data['phone'],
                    ':address' => $data['address'],
                    ':email' => $data['email'],
                    ':comment' => $data['comment'],
                    ':id' => $selectedContact['id'],
                ]);

                $message = 'Запись обновлена';
                $messageType = 'success';
                $selectedContact = array_merge($selectedContact, $data);
            } catch (Throwable) {
                $message = 'Ошибка: запись не обновлена';
                $messageType = 'error';
                $selectedContact = array_merge($selectedContact, $data);
            }
        }
    }

    $html .= '<div class="editor-layout">';
    $html .= '<div class="selection-list">';

    foreach ($contacts as $contact) {
        $classes = 'selection-link';
        if ((int) $contact['id'] === (int) $selectedContact['id']) {
            $classes .= ' current';
        }

        $html .= sprintf(
            '<a class="%s" href="%s">%s</a>',
            e($classes),
            e(buildUrl(['page' => 'edit', 'contact_id' => (int) $contact['id']])),
            e(formatFullName($contact))
        );
    }

    $html .= '</div>';
    $html .= '<div class="editor-form">';
    $html .= renderStatusMessage($message, $messageType);
    $html .= renderContactForm(
        getFormData($selectedContact),
        'Сохранить изменения',
        buildUrl(['page' => 'edit', 'contact_id' => (int) $selectedContact['id']])
    );
    $html .= '</div></div></section>';

    return $html;
}
