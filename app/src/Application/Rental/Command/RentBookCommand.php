<?php

namespace App\Application\Rental\Command;

final class RentBookCommand
{
    public function __construct(
        public readonly string $memberId,
        public readonly string $copyId,
        public readonly string $startsAt,
        public readonly string $dueAt,
    ) {}
}
