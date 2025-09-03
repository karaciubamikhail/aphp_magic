<?php
namespace Objects\Traits;

trait TMobileUserAuth {
    private string $mobileLogin = 'mobileLogin';
    private string $mobilePassword = 'mobilePassword';

    public function checkAuth(string $login, string $password): bool {
        return $this->mobileLogin === $login && $this->mobilePassword === $password;
    }
}