<?php
namespace Objects\Traits;

trait TAppUserAuth {
    private string $appLogin = 'appLogin';
    private string $appPassword = 'appPassword';

    public function checkAuth(string $login, string $password): bool {
        return $this->appLogin === $login && $this->appPassword === $password;
    }
}