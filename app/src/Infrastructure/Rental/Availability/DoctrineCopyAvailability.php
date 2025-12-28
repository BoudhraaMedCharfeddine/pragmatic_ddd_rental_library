<?php

namespace App\Infrastructure\Rental\Availability;

use App\Domain\Rental\Port\CopyAvailability;
use Doctrine\DBAL\Connection;

final class DoctrineCopyAvailability implements CopyAvailability
{
    public function __construct(private readonly Connection $db) {}

    public function claimAvailableCopy(string $copyId): bool
    {
        // Atomic claim: succeeds only if status is AVAILABLE
        $affected = $this->db->executeStatement(
            "UPDATE book_copies
             SET status = 'RENTED'
             WHERE copy_id = :copy_id AND status = 'AVAILABLE'",
            ['copy_id' => $copyId]
        );

        return $affected === 1;
    }
}
