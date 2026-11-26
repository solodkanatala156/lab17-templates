<?php

require_once __DIR__ . '/global_class.php';

class User extends GlobalClass {

    public function __construct($db) {
        parent::__construct('users', $db);
    }

    public function addUser($login, $password, $regdate) {

        if (!$this->checkValid($login, $password, $regdate)) {
            return false;
        }

        if ($this->isExists('login', $login)) {
            return false;
        }

        return $this->add([
            'login' => $login,
            'password' => password_hash(
                $password,
                PASSWORD_DEFAULT
            ),
            'regdate' => $regdate
        ]);
    }

    public function editUser($id, $login, $password, $regdate) {

        if (!$this->checkValid($login, $password, $regdate)) {
            return false;
        }

        return $this->edit($id, [
            'login' => $login,
            'password' => password_hash(
                $password,
                PASSWORD_DEFAULT
            ),
            'regdate' => $regdate
        ]);
    }

    public function isExistsUser($login) {
        return $this->isExists('login', $login);
    }

    public function getUserOnLogin($login) {
        return $this->getField('login', $login);
    }

    private function checkValid($login, $password, $regdate) {

        if (!$this->valid->validLogin($login)) {
            return false;
        }

        if (!$this->valid->validString($password, 6, 255)) {
            return false;
        }

        if (!$this->valid->validTimeStamp($regdate)) {
            return false;
        }

        return true;
    }
}
