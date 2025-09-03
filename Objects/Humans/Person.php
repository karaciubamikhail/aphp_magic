<?php
namespace Objects\Humans;

class Person {
    private array $data = [];
    public string $name;
    public string $surname;
    private string $login;
    private string $password;
    protected string $department = 'BlackWings';
    protected const COMPANY = 'Netology';

    public function __construct(string $name, string $surname, string $login, string $password) {
        $this->name = $name;
        $this->surname = $surname;
        $this->login = $login;
        $this->password = $password;
    }

    public function getName(): string {
        return $this->name;
    }

    public function getLogin(): string {
        return $this->login;
    }

    public function getPassword(): string {
        return $this->password;
    }

    public function __sleep(): array {
        echo 'Начинаем конвертировать объект в строку' . PHP_EOL;
        return ['name', 'login', 'password', 'surname'];
    }

    public function __wakeup(): void {
        echo 'Начинаем конвертировать строку в объект' . PHP_EOL;
    }

    public function __get($name) {
        echo "Получение '$name'\n";
        return $this->data[$name] ?? null;
    }

    public function __set($name, $value) {
        echo "Установка '$name' в '$value'\n";
        $this->data[$name] = $value;
    }

    public function __toString(): string {
        return $this->name . ' ' . $this->surname;
    }
}