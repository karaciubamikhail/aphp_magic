<?php
namespace Objects\Humans;

class PeopleList implements \Iterator {
    private array $storage = [];
    private int $position = 0;

    public function set($key, $val): void {
        $this->storage[$key] = $val;
    }

    public function current(): mixed {
        return current($this->storage);
    }

    public function next(): void {
        next($this->storage);
    }

    public function key(): mixed {
        return key($this->storage);
    }

    public function valid(): bool {
        return null !== key($this->storage);
    }

    public function rewind(): void {
        reset($this->storage);
    }
}