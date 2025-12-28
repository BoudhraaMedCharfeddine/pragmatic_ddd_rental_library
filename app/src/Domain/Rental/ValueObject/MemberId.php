<?php

namespace App\Domain\Rental\ValueObject;

final class MemberId
{
    public function __construct(public readonly string $value)
    {
        if (trim($value) === '') {
            throw new \InvalidArgumentException('MemberId cannot be empty.');
        }
    }
}
