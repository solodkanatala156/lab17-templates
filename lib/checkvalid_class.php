<?php

class CheckValid {

    private $config;

    public function __construct($config) {
        $this->config = $config;
    }

    public function validString($string, $min_length = 1, $max_length = 255) {
        if (!is_string($string)) {
            return false;
        }

        $length = mb_strlen($string);

        return $length >= $min_length && $length <= $max_length;
    }

    public function validLogin($login) {
        return $this->validString(
            $login,
            $this->config->min_login,
            $this->config->max_login
        ) && $this->isOnlyLettersAndDigits($login);
    }

    public function validHash($hash) {
        return $this->validString($hash, 1, 255);
    }

    public function validTimeStamp($time) {
        return $this->isNotNegativeInteger($time);
    }

    public function isOnlyLettersAndDigits($string) {
        return is_string($string) &&
            preg_match('/^[a-zA-Z0-9]+$/', $string) === 1;
    }

    public function isNegativeInteger($number) {
        return filter_var($number, FILTER_VALIDATE_INT) !== false
            && $number < 0;
    }

    public function isNotNegativeInteger($number) {
        return filter_var($number, FILTER_VALIDATE_INT) !== false
            && $number >= 0;
    }

    public function isIntNumber($number) {
        return filter_var($number, FILTER_VALIDATE_INT) !== false;
    }

    public function isContainsQuote($string) {
        return is_string($string) &&
            preg_match('/[\'"]/', $string) === 1;
    }
}
