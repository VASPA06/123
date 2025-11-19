<?php
session_start();

require_once __DIR__ . '/model/abstract/User.php';
require_once __DIR__ . '/model/users/Reader.php';
require_once __DIR__ . '/model/users/Librarian.php';
require_once __DIR__ . '/model/users/Administrator.php';
require_once __DIR__ . '/database/UserSaverInterface.php';
require_once __DIR__ . '/database/UserSaver.php';
require_once __DIR__ . '/model/users/UserFactory.php';
require_once __DIR__ . '/database/SaverFactory.php';

use lab6\database\SaverFactory;
use lab6\model\users\UserFactory;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: views/register.php');
    exit();
}

$fullName = $_POST['full_name'];
$login = $_POST['login'];
$password = $_POST['password'] ?? '';



if (empty($fullName) || empty($login) || empty($password)) {
    $_SESSION['error_message'] = 'Все поля обязательны для заполнения.';
    header('Location: views/register.php');
    exit();
}

$userData = [
    'id' => null,
    'login' => $login,
    'password' => $password,
    'full_name' => $fullName
];

$db_connection = mysqli_connect("localhost", "root", "123123", "library_database");
if (!$db_connection) {
    $_SESSION['error_message'] = 'Ошибка подключения к базе данных.';
    header('Location: views/register.php');
    exit();
}

$user = UserFactory::create('reader', $userData);
$saver = SaverFactory::createUser($db_connection);

if ($saver->save($user)) {
    $_SESSION['user_id'] = $user->getId();
    $_SESSION['username'] = $user->getLogin();
    $_SESSION['role'] = $user->getRole();
    $_SESSION['fullName'] = $user->getFullName();
    $_SESSION['success_message'] = "Пользователь $fullName успешно зарегистрирован!";
    header('Location: public/index.php');
    exit();
} else {
    $_SESSION['error_message'] = 'Произошла ошибка при сохранении. Возможно, такой логин уже существует.';
    header('Location: views/register.php');
    exit();
}