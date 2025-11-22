<?php
session_start();
require_once __DIR__ . '/autoload.php';
use lab6\model\books\PublicationFactory;
use lab6\database\SaverFactory;

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['book_type']) || empty($_POST['title'])) {
    $_SESSION['admin_message_error'] = 'Ошибка: Тип и название издания обязательны для заполнения.';
    header('Location: views/admin.php');
    exit();
}

$db = new mysqli("localhost", "root", "123123", "library_database");
try {
    $publication = PublicationFactory::create($_POST['book_type'], $_POST);
    $saver = SaverFactory::createPublicationSaver($db);
    if ($saver->savePublication($publication)) {
        $_SESSION['admin_message_success'] = 'Издание "' .$_POST['title']. '" успешно добавлено!';
    } else {
        $_SESSION['admin_message_error'] = 'Произошла ошибка при сохранении издания в базу данных.';
    }

} catch (\Exception $e) {
    error_log($e->getMessage());
    $_SESSION['admin_message_error'] = 'Произошла критическая ошибка: ' . $e->getMessage();
}


header('Location: views/admin.php');
exit();