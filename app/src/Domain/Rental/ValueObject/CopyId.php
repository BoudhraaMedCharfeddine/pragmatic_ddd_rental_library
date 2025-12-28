<?php

namespace App\Domain\Rental\ValueObject;

final class CopyId
{
    public function __construct(public readonly string $value)
    {
        if (trim($value) === '') {
            throw new \InvalidArgumentException('CopyId cannot be empty.');
        }
    }
}
