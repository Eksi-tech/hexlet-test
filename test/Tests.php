<?php


require_once 'vendor/autoload.php';
use function randomFunc\capitalize;

// Теперь можно использовать функцию capitalize()

if (capitalize('hello') !== 'Hello') {
    throw new \Exception('Функция работает неверно!');
}

if (capitalize('') !== '') {
    throw new \Exception('Функция работает неверно!');
}

echo 'Все тесты пройдены!';