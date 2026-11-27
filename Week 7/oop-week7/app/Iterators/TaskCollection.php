<?php

declare(strict_types=1);

namespace App\Iterators;

use ArrayIterator;
use IteratorAggregate;
use Traversable;

/** @implements IteratorAggregate<int, string> */
class TaskCollection implements IteratorAggregate
{
    /** @param list<string> $tasks */
    public function __construct(private array $tasks = [])
    {
    }

    public function add(string $task): void
    {
        $this->tasks[] = $task;
    }

    /** @return Traversable<int, string> */
    public function getIterator(): Traversable
    {
        return new ArrayIterator($this->tasks);
    }
}
