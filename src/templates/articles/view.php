<?php include __DIR__ . '/../header.php'; ?>

<h1><?= $article->getName() ?></h1>

<div>by <?= $author->getNickname() ?? 'unknown :(' ?></div>

<p><?= $article->getText() ?></p>

<details>
    <summary>Изменить статью</summary>
    <form action="/articles/<?= $article->getId() ?>/edit" method="post">
        <div>
            <label for="name">Название статьи:</label>
            <input type="text" id="name" name="name" value="<?= $article->getName() ?>">
        </div>
        <div>
            <label for="text">Текст статьи:</label>
            <textarea id="text" name="text"><?= $article->getText() ?></textarea>
        </div>
        <button type="submit">Сохранить</button>
    </form>
</details>

<?php include __DIR__ . '/../footer.php'; ?>
