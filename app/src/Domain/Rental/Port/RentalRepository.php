<?php

namespace App\Domain\Rental\Port;

use App\Domain\Rental\Aggregate\Rental;
use App\Domain\Rental\ValueObject\RentalId;

interface RentalRepository
{
    public function save(Rental $rental): void;
    public function get(RentalId $id): ?Rental;
    public function findActiveByCopyId(string $copyId): ?Rental;
}
