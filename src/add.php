<?php

declare(strict_types=1);

blockDirectAccess('add.php');

function renderAddPage(): string
{
    $data = getFormData();
    $message = null;
    $messageType = 'success';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $data = getFormData($_POST);
        $validationError = validateContactData($data);

        if ($validationError !== null) {
            $message = $validationError;
            $messageType = 'error';
        } else {
            try {
                $pdo = getDbConnection();
                $statement = $pdo->prepare(
                    'INSERT INTO contacts (surname, name, patronymic, gender, birth_date, phone, address, email, comment)
                     VALUES (:surname, :name, :patronymic, :gender, :birth_date, :phone, :address, :email, :comment)'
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
                ]);

                $message = 'Запись добавлена';
                $messageType = 'success';
                $data = getFormData();
            } catch (Throwable) {
                $message = 'Ошибка: запись не добавлена';
                $messageType = 'error';
            }
        }
    }

    $html = '<section class="panel">';
    $html .= '<h1>Добавление записи</h1>';
    $html .= renderStatusMessage($message, $messageType);
    $html .= renderContactForm($data, 'Добавить запись', buildUrl(['page' => 'add']));
    $html .= '</section>';

    return $html;
}
