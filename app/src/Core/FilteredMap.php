<?php

//From book : "(2016) Learning PHP 7 - Antonio Lopez"

namespace App\Core;

class FilteredMap
{
    private $map;
    public function __construct(array $baseMap)
    {
        $this->map = $baseMap;
    }
    public function has(string $name): bool
    {
        return isset($this->map[$name]);
    }
    public function get(string $name)
    {
        return $this->map[$name] ?? null;
    }
    public function getInt(string $name)
    {
        return (int) $this->get($name);
    }
    public function getNumber(string $name)
    {
        if ($this->get($name) === "") return 0;
        return (float) $this->get($name);
    }
    public function getString(string $name, bool $filter = true)
    {
        $value = (string) $this->get($name);
        return $filter ? addslashes($value) : $value;
    }
}
