<?php

abstract class BaseService
{
    protected function requireNotEmpty(string $value, string $message): void
    {
        if (trim($value) === '') {
            throw new InvalidArgumentException($message);
        }
    }

    protected function minLength(string $value, int $min, string $message): void
    {
        if (mb_strlen(trim($value)) < $min) {
            throw new InvalidArgumentException($message);
        }
    }
}
