<?php

declare(strict_types=1);

namespace BM\WooReviewCenter\Reviews;

final class ImportResult
{
    public int $created = 0;

    /** @var array<int, array{index:int, messages:string[]}> */
    public array $errors = [];

    public function addError(int $index, array $messages): void
    {
        $this->errors[] = ['index' => $index, 'messages' => $messages];
    }

    public function failed(): int
    {
        return count($this->errors);
    }
}
