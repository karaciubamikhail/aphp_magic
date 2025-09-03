<?php
namespace Objects\Humans;

use Objects\Traits\TAppUserAuth;
use Objects\Traits\TMobileUserAuth;

class AuthModule {
    use TMobileUserAuth, TAppUserAuth {
        TMobileUserAuth::checkAuth insteadof TAppUserAuth;
        TAppUserAuth::checkAuth as checkAppAuth;
    }

    private string $loginValue;
    private string $passwordValue;
    private string $type;

    public function __construct(string $login, string $password) {
        $this->loginValue = $login;
        $this->passwordValue = $password;
        $this->type = 'Unknown_Access';
    }

    public function accessType(): string {
        if ($this->checkAuth($this->loginValue, $this->passwordValue)) {
            $this->type = 'Mobile_Access';
        } elseif ($this->checkAppAuth($this->loginValue, $this->passwordValue)) {
            $this->type = 'App_Access';
        }

        return $this->type;
    }
}