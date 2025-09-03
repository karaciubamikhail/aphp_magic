<?php
require_once __DIR__ . '/../vendor/autoload.php';

use Objects\Humans\AuthModule;

function runTest(string $description, string $login, string $password, string $expected) {
    $auth = new AuthModule($login, $password);
    $result = $auth->accessType();
    
    echo "Тест: $description\n";
    echo "Ожидается: $expected\n";
    echo "Получено: $result\n";
    echo $result === $expected ? "✅ Успех\n" : "❌ Ошибка\n";
    echo str_repeat("-", 40) . "\n";
}

// Тестовые случаи
runTest("Мобильная авторизация", "mobileLogin", "mobilePassword", "Mobile_Access");
runTest("App авторизация", "appLogin", "appPassword", "App_Access");
runTest("Неверные данные", "wrong", "wrong", "Unknown_Access");