<?php
declare(strict_types=1);

use App\Classes\User;
use App\Classes\SuperUser;

spl_autoload_register(function (string $className): void {
    $classPath = str_replace('App\\', 'src/', $className);
    $file = __DIR__ . '/' . str_replace('\\', '/', $classPath) . '.php';
    
    if (file_exists($file)) {
        require $file;
    }
});

$user1 = new User('Ясуо', 'yasuo_mid', 'wind_wall1');
$user2 = new User('Ари', 'ahri_fox', 'charm2024');
$user3 = new User('Дариус', 'darius_top', 'nokus9');

$user1->showInfo();
$user2->showInfo();
$user3->showInfo();

$admin = new SuperUser('Админ', 'admin_root', 'secret', 'Администратор');
$admin->showInfo();
