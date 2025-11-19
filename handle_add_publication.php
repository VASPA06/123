<?php
// Файл: lab6/handle_add_publication.php

session_start();
require_once __DIR__ . '/autoload.php';

// Используем "адреса" наших фабрик
use lab6\model\books\PublicationFactory;
use lab6\database\SaverFactory;

// ==================================================================
//  ШАГ 1: ЗАЩИТА СКРИПТА
// ==================================================================

// Проверяем, является ли пользователь администратором
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'administrator') {
    http_response_code(403); // Отправляем HTTP-статус "Доступ запрещен"
    echo "У вас нет прав для выполнения этого действия.";
    exit();
}

// Проверяем, что данные пришли методом POST и что ключевые поля не пустые
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['book_type']) || empty($_POST['title'])) {
    $_SESSION['admin_message_error'] = 'Ошибка: Тип и название издания обязательны для заполнения.';
    header('Location: views/admin.php');
    exit();
}


// ==================================================================
//  ШАГ 2: ПОДКЛЮЧЕНИЕ К БД И ОБРАБОТКА ДАННЫХ
// ==================================================================

$db = new mysqli("localhost", "root", "123123", "library_database");
if ($db->connect_error) {
    // В реальном проекте ошибку нужно логировать, а не выводить на экран
    die("Критическая ошибка подключения к базе данных: " . $db->connect_error);
}


try {
    // 1. Используем Фабрику Моделей, чтобы создать нужный объект (Book, Journal, etc.)
    // Фабрика сама разберется, какие данные взять из массива $_POST.
    $publication = PublicationFactory::create($_POST['book_type'], $_POST);

    // 2. Используем Фабрику "Сохраняторов", чтобы получить нужный инструмент
    $saver = SaverFactory::createPublicationSaver($db);

    // 3. Сохраняем созданный объект в базу данных
    if ($saver->savePublication($publication)) {
        // Если сохранение прошло успешно, устанавливаем сообщение об успехе
        $_SESSION['admin_message_success'] = 'Издание "' . htmlspecialchars($_POST['title']) . '" успешно добавлено!';
    } else {
        // Если метод save() вернул false
        $_SESSION['admin_message_error'] = 'Произошла ошибка при сохранении издания в базу данных.';
    }

} catch (\Exception $e) {
    // Этот блок сработает, если, например, PublicationFactory выбросит исключение
    // (например, пришел неизвестный тип издания)
    error_log($e->getMessage()); // Записываем реальную ошибку в лог сервера
    $_SESSION['admin_message_error'] = 'Произошла критическая ошибка: ' . $e->getMessage();
}


// ==================================================================
//  ШАГ 3: ВОЗВРАЩАЕМ АДМИНИСТРАТОРА ОБРАТНО
// ==================================================================
header('Location: views/admin.php');
exit();