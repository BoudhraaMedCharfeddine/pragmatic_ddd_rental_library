<?php

namespace App\Domain\Rental\Port;

interface CopyAvailability
{
    /**
     * Atomically marks a copy as RENTED if it is currently AVAILABLE.
     * Returns true if the claim succeeded, false otherwise.
     */
    public function claimAvailableCopy(string $copyId): bool;
}
