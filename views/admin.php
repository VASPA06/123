<?php
session_start();
require_once '../autoload.php';

use lab6\database\finders\FindersFactory;

// --- ЗАЩИТА СТРАНИЦЫ ---
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'administrator') {
    header('Location: index.php');
    exit();
}

// --- ПОЛУЧЕНИЕ ДАННЫХ ---
$db = new mysqli("localhost", "root", "123123", "library_database");
if ($db->connect_error) {
    die("Ошибка подключения: " . $db->connect_error);
}

$publicationFinder = FindersFactory::createPublicationFinder($db);
$publications = $publicationFinder->findAll();

$genresResult = $db->query("SELECT name FROM genres ORDER BY name");
$allGenres = $genresResult->fetch_all(MYSQLI_ASSOC);
$allGenres = array_column($allGenres, 'name');
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Админ-панель - Учет изданий</title>
    <!-- <link rel="stylesheet" href="../public/css/style.css"> -->
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background-color: #f0f2f5;
            margin: 0;
            padding: 20px;
        }
        .admin-panel-container {
            display: flex;
            gap: 30px;
            max-width: 1200px;
            margin: auto;
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        .form-column {
            flex: 1;
            min-width: 300px;
        }
        .list-column {
            flex: 2;
        }
        h1, h2 {
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
            margin-top: 0;
        }
        a {
            color: #007bff;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
        input[type="text"], input[type="number"], select {
            width: 100%;
            padding: 8px;
            margin-top: 4px;
            margin-bottom: 12px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }
        button {
            width: 100%;
            padding: 10px;
            border: none;
            border-radius: 4px;
            background-color: #007bff;
            color: white;
            cursor: pointer;
            font-size: 16px;
        }
        .publication-item {
            border: 1px solid #e0e0e0;
            padding: 15px;
            margin-bottom: 10px;
            border-radius: 5px;
            background: #f9f9f9;
        }
        .publication-item h3 { margin-top: 0; }
        .publications-list-container {
            max-height: 600px;
            overflow-y: auto;
            padding-right: 10px;
        }
    </style>
</head>
<body>
<p><a href="../public/index.php">Вернуться на главную</a></p>
<a href="report.php">Посмотреть отчет по типам</a>
<?php
if (isset($_SESSION['admin_message_success'])) {
    echo '<p style="color: green;">' . $_SESSION['admin_message_success'] . '</p>';
    unset($_SESSION['admin_message_success']);
}
if (isset($_SESSION['admin_message_error'])) {
    echo '<p style="color: red;">' . $_SESSION['admin_message_error'] . '</p>';
    unset($_SESSION['admin_message_error']);
}
?>

<div class="admin-panel-container">
    <div class="form-column">
        <h2>Добавить новое издание</h2>
        <form action="../handle_add_publication.php" method="POST">
            <div>
                <label>Тип издания:</label><br>
                <select name="book_type" required>
                    <option value="book">Книга</option>
                    <option value="journal">Журнал</option>
                    <option value="newspaper">Газета</option>
                </select>
            </div>
            <div><label>Название: <input type="text" name="title" required></label></div>
            <div><label>Год издания: <input type="number" name="publication_year"></label></div>
            <div><label>Автор(ы) (через запятую): <input type="text" name="authors"></label></div>
            <div><label>ISBN: <input type="text" name="isbn"></label></div>
            <div>
                <label>Возрастная категория:</label><br>
                <select name="age_category">
                    <option value="">Не указана</option>
                    <option value="children">Для детей</option>
                    <option value="adolescents">Для подростков</option>
                    <option value="adults">Для взрослых</option>
                </select>
            </div>
            <div>
                <label>Жанры:</label><br>
                <?php foreach ($allGenres as $genre): ?>
                    <label style="display: block;">
                        <input type="checkbox" name="genres[]" value="<?= $genre ?>"> <?= $genre ?>
                    </label>
                <?php endforeach; ?>
            </div>
            <br>
            <button type="submit">Добавить издание</button>
        </form>
    </div>

    <!-- ПРАВАЯ КОЛОНКА СО СПИСКОМ -->
    <div class="list-column">
        <h2>Список всех изданий (<?= count($publications) ?> шт.)</h2>
        <div class="publications-list-container">
            <?php if (empty($publications)): ?>
                <p>В библиотеке пока нет ни одного издания.</p>
            <?php else: ?>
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
                        <?php elseif ($pub instanceof \lab6\model\books\Journal): ?>
                            <?php if ($pub->getIssueNumber()): ?><p><strong>Номер выпуска:</strong> <?= $pub->getIssueNumber() ?></p><?php endif; ?>
                        <?php elseif ($pub instanceof \lab6\model\books\Newspaper): ?>
                            <?php if ($pub->getIssueDate()): ?><p><strong>Дата выпуска:</strong> <?= $pub->getIssueDate() ?></p><?php endif; ?>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>