<?php
session_start();

// --- ЗАЩИТА СТРАНИЦЫ ---
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'administrator') {
    header('Location: index.php');
    exit();
}

// --- ПОЛУЧЕНИЕ ДАННЫХ ДЛЯ ОТЧЕТА ---
$db = new mysqli("localhost", "root", "123123", "library_database");
if ($db->connect_error) {
    die("Ошибка подключения: " . $db->connect_error);
}

// SQL-запрос, который считает и общее количество, и количество выданных
$sql = "SELECT
            b.book_type,
            COUNT(bi.id) AS total_count,
            SUM(CASE WHEN bi.status = 'issued' THEN 1 ELSE 0 END) AS issued_count
        FROM
            books b
        LEFT JOIN
            book_instances bi ON b.id = bi.book_id
        WHERE
            b.book_type IS NOT NULL AND b.book_type != ''
        GROUP BY
            b.book_type
        ORDER BY
            b.book_type ASC";

$result = $db->query($sql);

$reportData = [];
$total_all = 0;
$total_issued = 0;

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $reportData[] = $row; // Просто добавляем всю строку в массив
        $total_all += $row['total_count'];
        $total_issued += $row['issued_count'];
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Отчет по экземплярам изданий</title>
    <link rel="stylesheet" href="../public/css/style.css">
    <style>
        body { font-family: sans-serif; padding: 20px; max-width: 800px; margin: auto; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        th { background-color: #f4f4f4; }
        tfoot tr { background-color: #f0f0f0; font-weight: bold; }
    </style>
</head>
<body>

<h1>Отчет: Статус экземпляров по типам изданий</h1>
<p><a href="admin.php">Вернуться в админ-панель</a></p>

<?php if (empty($reportData)): ?>
    <p>В библиотеке нет зарегистрированных экземпляров изданий.</p>
<?php else: ?>
    <table>
        <thead>
        <tr>
            <th>Тип издания</th>
            <th>Выдано читателям</th>
            <th>Всего экземпляров</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($reportData as $row): ?>
            <tr>
                <td><?= ucfirst($row['book_type']) ?></td>
                <td><?= $row['issued_count'] ?></td>
                <td><?= $row['total_count'] ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
        <tfoot>
        <tr>
            <td>Итого</td>
            <td><?= $total_issued ?></td>
            <td><?= $total_all ?></td>
        </tr>
        </tfoot>
    </table>
<?php endif; ?>

</body>
</html>