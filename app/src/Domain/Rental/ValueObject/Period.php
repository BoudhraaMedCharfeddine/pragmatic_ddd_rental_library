<?php

namespace App\Domain\Rental\ValueObject;

use App\Domain\Rental\Exception\DomainException;

final class Period
{
    public function __construct(
        public readonly \DateTimeImmutable $startsAt,
        public readonly \DateTimeImmutable $dueAt,
    ) {
        if ($dueAt <= $startsAt) {
            throw new DomainException('Due date must be after start date.');
        }
    }
}
