<?php

declare(strict_types=1);

function blockDirectAccess(string $fileName): void
{
    if (basename((string) ($_SERVER['SCRIPT_NAME'] ?? '')) === $fileName) {
        http_response_code(404);
        exit;
    }
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function getPageParam(): string
{
    $allowedPages = ['view', 'add', 'edit', 'delete'];
    $page = $_GET['page'] ?? 'view';

    return in_array($page, $allowedPages, true) ? $page : 'view';
}

function getSortParam(): string
{
    $allowedSorts = ['created', 'surname', 'birth_date'];
    $sort = $_GET['sort'] ?? 'created';

    return in_array($sort, $allowedSorts, true) ? $sort : 'created';
}

function getPositiveInt(string $key, int $default = 1): int
{
    $value = filter_input(INPUT_GET, $key, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1],
    ]);

    return $value !== false && $value !== null ? $value : $default;
}

function buildUrl(array $params = []): string
{
    $query = http_build_query($params);

    return 'index.php' . ($query === '' ? '' : '?' . $query);
}

function renderStatusMessage(?string $message, string $type = 'success'): string
{
    if ($message === null || $message === '') {
        return '';
    }

    $class = $type === 'error' ? 'status-message error' : 'status-message success';

    return sprintf('<div class="%s">%s</div>', $class, e($message));
}

function getFormData(array $source = []): array
{
    $birthDate = trim((string) ($source['birth_date'] ?? ''));
    if ($birthDate !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $birthDate)) {
        $birthDate = '';
    }

    return [
        'surname' => trim((string) ($source['surname'] ?? '')),
        'name' => trim((string) ($source['name'] ?? '')),
        'patronymic' => trim((string) ($source['patronymic'] ?? '')),
        'gender' => trim((string) ($source['gender'] ?? '')),
        'birth_date' => $birthDate,
        'phone' => trim((string) ($source['phone'] ?? '')),
        'address' => trim((string) ($source['address'] ?? '')),
        'email' => trim((string) ($source['email'] ?? '')),
        'comment' => trim((string) ($source['comment'] ?? '')),
    ];
}

function validateContactData(array $data): ?string
{
    if ($data['surname'] === '' || $data['name'] === '') {
        return 'Ошибка: запись не добавлена';
    }

    $allowedGenders = ['', 'мужской', 'женский'];
    if (!in_array($data['gender'], $allowedGenders, true)) {
        return 'Ошибка: запись не добавлена';
    }

    if ($data['email'] !== '' && filter_var($data['email'], FILTER_VALIDATE_EMAIL) === false) {
        return 'Ошибка: запись не добавлена';
    }

    return null;
}

function renderContactForm(array $data, string $submitLabel, string $actionUrl): string
{
    $gender = $data['gender'];

    return '
        <form method="post" action="' . e($actionUrl) . '" class="contact-form">
            <div class="form-row">
                <label for="surname">Фамилия</label>
                <input id="surname" type="text" name="surname" value="' . e($data['surname']) . '" required>
            </div>
            <div class="form-row">
                <label for="name">Имя</label>
                <input id="name" type="text" name="name" value="' . e($data['name']) . '" required>
            </div>
            <div class="form-row">
                <label for="patronymic">Отчество</label>
                <input id="patronymic" type="text" name="patronymic" value="' . e($data['patronymic']) . '">
            </div>
            <div class="form-row">
                <label for="gender">Пол</label>
                <select id="gender" name="gender">
                    <option value=""' . ($gender === '' ? ' selected' : '') . '>Не указан</option>
                    <option value="мужской"' . ($gender === 'мужской' ? ' selected' : '') . '>мужской</option>
                    <option value="женский"' . ($gender === 'женский' ? ' selected' : '') . '>женский</option>
                </select>
            </div>
            <div class="form-row">
                <label for="birth_date">Дата рождения</label>
                <input id="birth_date" type="date" name="birth_date" value="' . e($data['birth_date']) . '">
            </div>
            <div class="form-row">
                <label for="phone">Телефон</label>
                <input id="phone" type="text" name="phone" value="' . e($data['phone']) . '">
            </div>
            <div class="form-row">
                <label for="address">Адрес</label>
                <input id="address" type="text" name="address" value="' . e($data['address']) . '">
            </div>
            <div class="form-row">
                <label for="email">E-mail</label>
                <input id="email" type="email" name="email" value="' . e($data['email']) . '">
            </div>
            <div class="form-row form-row-textarea">
                <label for="comment">Комментарий</label>
                <textarea id="comment" name="comment" rows="4">' . e($data['comment']) . '</textarea>
            </div>
            <button class="button primary-button form-button" type="submit">' . e($submitLabel) . '</button>
        </form>
    ';
}

function getContactsForSelection(): array
{
    $pdo = getDbConnection();
    $statement = $pdo->query(
        'SELECT id, surname, name, patronymic, gender, birth_date, phone, address, email, comment
         FROM contacts
         ORDER BY surname ASC, name ASC, patronymic ASC, id ASC'
    );

    return $statement->fetchAll();
}

function formatFullName(array $contact): string
{
    return trim($contact['name'] . ' ' . $contact['surname']);
}

function formatSurnameWithInitials(array $contact): string
{
    $initials = '';

    if ($contact['name'] !== '') {
        $initials .= getUtf8Initial($contact['name']) . '.';
    }

    if ($contact['patronymic'] !== '') {
        $initials .= getUtf8Initial($contact['patronymic']) . '.';
    }

    return trim($contact['surname'] . ' ' . $initials);
}

function getUtf8Initial(string $value): string
{
    if ($value === '') {
        return '';
    }

    preg_match('/^./u', $value, $matches);

    return $matches[0] ?? '';
}
