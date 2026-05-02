<?php

namespace MyProject\Controllers;

use MyProject\Models\Articles\Article;
use MyProject\Models\Users\User;
use MyProject\View\View;

class ArticlesController
{
    /** @var View */
    private $view;

    public function __construct()
    {
        $this->view = new View(__DIR__ . '/../../templates');
    }

    public function view(int $articleId): void
    {
        $article = Article::getById($articleId);

        if ($article === null) {
            $this->view->renderHtml('errors/404.php', [], 404);
            return;
        }

        $this->view->renderHtml('articles/view.php', [
            'article' => $article,
            'author' => $article->getAuthor(),
        ]);
    }

    public function edit(int $articleId): void
    {
        /** @var Article|null $article */
        $article = Article::getById($articleId);

        if ($article === null) {
            $this->view->renderHtml('errors/404.php', [], 404);
            return;
        }

        if (!empty($_POST)) {
            $article->setName($_POST['name']);
            $article->setText($_POST['text']);
            $article->save();
        }

        $this->view->renderHtml('articles/view.php', [
            'article' => $article,
            'author' => $article->getAuthor(),
        ]);
    }

    public function add(): void
    {
        $author = User::getById(1);

        if ($author === null) {
            $this->view->renderHtml('errors/404.php', [], 404);
            return;
        }

        $article = new Article();
        $article->setAuthor($author);
        $article->setName('Новое название статьи');
        $article->setText('Новый текст статьи');
        $article->save();

        $this->view->renderHtml('articles/view.php', [
            'article' => $article,
            'author' => $author,
        ]);
    }
}
