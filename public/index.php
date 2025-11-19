<?php
session_start();
require_once '../autoload.php';

use lab6\database\finders\FindersFactory;
$db = new mysqli("localhost", "root", "123123", "library_database");
if ($db->connect_error) {
    die("Ошибка подключения: " . $db->connect_error);
}

$publicationFinder = FindersFactory::createPublicationFinder($db);
$publications = $publicationFinder->findAll();
$genresResult = $db->query("SELECT name FROM genres ORDER BY name");
$allGenres = array_column($genresResult->fetch_all(MYSQLI_ASSOC), 'name');

$criteria = [
        'title' => $_GET['title'] ?? null,
        'author' => $_GET['author'] ?? null,
        'age_category' => $_GET['age_category'] ?? null,
        'genre' => $_GET['genre'] ?? null,
];
$criteria = array_filter($criteria);
if (!empty($criteria)) {
    $publications = $publicationFinder->findByCriteria($criteria);
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Главная страница - Каталог</title>
    <style>
        /* ВАШИ СТИЛИ ДЛЯ ВЕРХНЕЙ ПАНЕЛИ */
        .top-bar {
            background-color: lightgray;
            align-items: center;
            justify-content: space-between;
            display: flex;
            border-bottom: 2px solid black;
        }
        .top-bar .left-side {
            display: flex;
            align-items: center;
            font-family: Arial, Helvetica, sans-serif;
            padding: 8px;
            font-weight: bold;
        }
        .top-bar .right-side {
            display: flex;
            align-items: center;
            padding: 8px;
            gap: 8px;
        }
        .top-bar .right-side .button {
            border-radius: 4px;
            font-family: Arial, Helvetica, sans-serif;
            border-width: 1px;
        }
        .top-bar .right-side .text {
            font-family: Arial, Helvetica, sans-serif;
            font-weight: bold;
        }

        /* Стили для остальной части страницы */
        body { font-family: Arial, sans-serif; margin: 0; }
        .main-content { padding: 20px; }
        .publication-item { border: 1px solid #ccc; padding: 15px; margin-bottom: 10px; border-radius: 5px; }
    </style>
</head>
<body>

<div class="top-bar">
    <p class="left-side">Система учета книг</p>
    <div class="right-side">
        <?php if (isset($_SESSION['username'])): ?>
            <span class="text">
                <?= $_SESSION['fullName']; ?>
            </span>
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'administrator'): ?>
                <form action="../views/admin.php" method="get" style="margin: 0;">
                    <button type="submit" class="button">Админ-панель</button>
                </form>
            <?php endif; ?>
            <form action="../handle_logout.php" method="post" style="margin: 0;">
                <button type="submit" class="button">Выйти</button>
            </form>
        <?php else: ?>
            <form action="../views/register.php" method="get" style="margin: 0;">
                <button type="submit" class="button">Зарегистрироваться</button>
            </form>
            <form action="../views/authorization.php" method="get" style="margin: 0;">
                <button type="submit" class="button">Войти</button>
            </form>
        <?php endif; ?>
    </div>
</div>

<div class="main-content">
    <h1>Каталог изданий</h1>

    <h3>Поиск</h3>
    <form method="GET" action="index.php">
        <input type="text" name="title" placeholder="Название..." value="<?= $_GET['title'] ?? '' ?>">
        <input type="text" name="author" placeholder="Автор..." value="<?= $_GET['author'] ?? '' ?>">
        <select name="age_category">
            <option value="">Все возрастные категории</option>
            <option value="children" <?= ($_GET['age_category'] ?? '') === 'children' ? 'selected' : '' ?>>Для детей</option>
            <option value="adolescents" <?= ($_GET['age_category'] ?? '') === 'adolescents' ? 'selected' : '' ?>>Для подростков</option>
            <option value="adults" <?= ($_GET['age_category'] ?? '') === 'adults' ? 'selected' : '' ?>>Для взрослых</option>
        </select>
        <select name="genre">
            <option value="">Все жанры</option>
            <?php foreach($allGenres as $genre): ?>
                <option value="<?= $genre ?>" <?= ($_GET['genre'] ?? '') === $genre ? 'selected' : '' ?>>
                    <?= $genre ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Найти</button>
        <a href="index.php">Сбросить</a>
    </form>
    <hr>

    <h3><?= !empty($criteria) ? 'Результаты поиска' : 'Все издания' ?> (<?= count($publications) ?> шт.)</h3>
    <?php foreach ($publications as $pub): ?>
        <div class="publication-item">
            <h3><?= $pub->getTitle() ?> (<?= $pub->getPublicationYear() ?>)</h3>
            <p><strong>Тип:</strong> <?= $pub->getType() ?></p>
            <?php if ($pub instanceof \lab6\model\books\Book): ?>
                <?php $authors = $pub->getAuthors(); ?>
                <?php if (!empty($authors)): ?><p><strong>Автор(ы):</strong> <?= implode(', ', $authors) ?></p><?php endif; ?>
                <?php if ($pub->getAgeCategory()): ?><p><strong>Возрастная категория:</strong> <?= $pub->getAgeCategory() ?></p><?php endif; ?>
                <?php if ($pub->getIsbn()): ?><p><strong>ISBN:</strong> <?= $pub->getIsbn() ?></p><?php endif; ?>
                <?php $genres = $pub->getGenres(); ?>
                <?php if (!empty($genres)): ?><p><strong>Жанры:</strong> <?= implode(', ', $genres) ?></p><?php endif; ?>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</div>

</body>
</html>