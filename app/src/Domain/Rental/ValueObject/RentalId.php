<?php

namespace App\Domain\Rental\ValueObject;

use Symfony\Component\Uid\Uuid;

final class RentalId
{
    public function __construct(public readonly string $value)
    {
        Uuid::fromString($value);
    }

    public static function new(): self
    {
        return new self(Uuid::v7()->toRfc4122());
    }
}
