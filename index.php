<?php
declare(strict_types=1);

require_once __DIR__ . '/autoload.php';
require_once __DIR__ . '/template.php';

use Objects\Humans as Human;

ob_start();
?>

<div class="task">
    <h2 class="task-title">Задача 2: Авторизация</h2>
    <div class="auth-output">
        <?php
        $accessHit = [
            new Human\AuthModule('mobileLogin', 'mobilePassword'),
            new Human\AuthModule('appLogin', 'appPassword')
        ];

        foreach ($accessHit as $element) {
            echo '<div class="auth-line">Тип подключения - <span class="success">' 
                . htmlspecialchars($element->accessType()) . '</span></div>';
        }
        ?>
    </div>
</div>

<div class="task">
    <h2 class="task-title">Задача 3: Работа с пользователями</h2>
    
    <div class="subsection">
        <h3>Демонстрация магических методов</h3>
        <div class="property-demo">
            <?php
            $user = new Human\Person('Joan', 'Cruz', 'user1', '1234');
            $user->newMethod = 'avada-kedabra';
            echo '__get-method demonstration: <span class="success">' . htmlspecialchars($user->newMethod) . '</span>';
            ?>
        </div>
    </div>

    <div class="divider"></div>

    <div class="subsection">
        <h3>Сериализация/десериализация</h3>
        <div class="serialization-output">
            <?php
            $userAsString = serialize($user);
            echo '<div class="serialization-line">Начинаем конвертировать объект в строку</div>';
            echo '<div class="code-block"><strong>Исходная строка:</strong>' . PHP_EOL;
            echo '<code>' . htmlspecialchars($userAsString) . '</code></div>' . PHP_EOL;
            
            $newUserAsString = str_replace('user1', 'user3', $userAsString);
            echo '<div class="serialization-line">Начинаем конвертировать строку в объект</div>';
            echo '<div class="code-block"><strong>Измененная строка:</strong>' . PHP_EOL;
            echo '<code>' . htmlspecialchars($newUserAsString) . '</code></div>' . PHP_EOL;
            
            $newUser = unserialize($newUserAsString);
            echo '<div class="result-block"><strong>Результат:</strong>' . PHP_EOL;
            echo 'Login: <span class="success">' . htmlspecialchars($newUser->getLogin()) . '</span>' . PHP_EOL;
            echo 'Password: ' . htmlspecialchars($newUser->getPassword()) . PHP_EOL;
            echo 'Name: ' . htmlspecialchars($newUser->getName()) . '</div>';
            ?>
        </div>
    </div>

    <div class="divider"></div>

    <div class="subsection">
        <h3>Список пользователей</h3>
        <div class="user-list">
            <?php
            $test = new Human\PeopleList();
            $test->set(1, new Human\Person('Bob', 'Tusck', 'user4', ''));
            $test->set(2, new Human\Person('Jackie', 'Cho', 'user5', ''));
            $test->set(3, new Human\Person('Barbara', 'Fraser', 'user6', ''));
            $test->set(4, new Human\Person('Aaron', 'Man', 'user7', ''));

            foreach ($test as $key => $val) {
                echo '<div class="user-card">';
                echo '<div class="user-id">#' . htmlspecialchars((string)$key) . '</div>';
                echo '<div class="user-name">' . htmlspecialchars((string)$val) . '</div>';
                echo '</div>';
            }
            ?>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
renderTemplate($content);
?>