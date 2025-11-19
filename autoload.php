<?php

/**
 * Простой PSR-4 автозагрузчик.
 */
spl_autoload_register(function ($class) {
    // Базовый префикс пространства имен
    $prefix = 'lab6\\';

    // Базовая директория для этого префикса (корень проекта)
    $base_dir = __DIR__ . '/';

    // Проверяем, использует ли класс наш базовый префикс
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        // Если нет, выходим. Этот автозагрузчик не для этого класса.
        return;
    }

    // Получаем относительное имя класса (без 'lab6\')
    $relative_class = substr($class, $len);

    // Собираем полный путь к файлу
    // lab6\database\finders\FindersFactory -> database/finders/FindersFactory.php
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';

    // Если файл существует, подключаем его
    if (file_exists($file)) {
        require $file;
    }
});