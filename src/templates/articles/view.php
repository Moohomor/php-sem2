<?php include __DIR__ . '/../header.php'; ?>

<h1><?= $article->getName() ?></h1>

<div>by <?= $author->getNickname() ?? 'unknown :(' ?></div>

<p><?= $article->getText() ?></p>

<?php include __DIR__ . '/../footer.php'; ?>
