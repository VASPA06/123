<?php
session_start();
// --- ИСПРАВЛЕННЫЙ БЛОК ---
require_once __DIR__ . '/model/abstract/User.php';
require_once __DIR__ . '/model/users/Reader.php';
require_once __DIR__ . '/model/users/Librarian.php';
require_once __DIR__ . '/model/users/Administrator.php';
require_once __DIR__ . '/model/users/UserFactory.php';

// Сначала "контракты" (интерфейсы)
require_once __DIR__ . '/database/UserSaverInterface.php';
require_once __DIR__ . '/database/finders/UserFinderInterface.php';

// А уже потом классы, которые их реализуют
require_once __DIR__ . '/database/UserSaver.php';
// ВОТ НЕДОСТАЮЩАЯ СТРОКА:
require_once __DIR__ . '/database/finders/UserFinder.php'; // <-- ДОБАВЛЕНО

// И фабрики
require_once __DIR__ . '/database/SaverFactory.php';
require_once __DIR__ . '/database/finders/FindersFactory.php';
use lab6\database\finders\FindersFactory;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: views/index.php');
    exit();
}

$login = $_POST["login"];
$password = $_POST["password"];

if (empty($login) || empty($password)) {
    $_SESSION['error_message'] = "Все поля обязательно должны быть заполнены";
    header('Location: views/authorization.php');
    exit();
}
$db_connection = mysqli_connect("localhost", "root", "123123", "library_database");
$user_finder = FindersFactory::createUserFinder($db_connection);
$user = $user_finder->findByLogin($login);
if ($user !== null && $password = $user->getPassword()) {
    $_SESSION['user_id'] = $user->getId();
    $_SESSION['username'] = $user->getLogin();
    $_SESSION['role'] = $user->getRole();
    $_SESSION['fullName'] = $user->getFullName();
    $_SESSION['success_message'] = "Вы успешно вошли в систему";
    header('Location: public/index.php');
    exit();

}  else {
    $_SESSION['error_message'] = "Вы ввели неверный логин или пароль";
    header('Location: views/authorization.php');
    exit();
}