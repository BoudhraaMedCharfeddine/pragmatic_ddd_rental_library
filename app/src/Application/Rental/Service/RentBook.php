<?php

use App\Application\Rental\Command\RentBookCommand;
use App\Domain\Rental\Aggregate\Rental;
use App\Domain\Rental\Port\CopyAvailability;
use App\Domain\Rental\Port\RentalRepository;
use App\Domain\Rental\ValueObject\CopyId;
use App\Domain\Rental\ValueObject\MemberId;
use App\Domain\Rental\ValueObject\Period;
use App\Domain\Rental\ValueObject\RentalId;
use Doctrine\DBAL\Connection;

final class RentBook
{
    public function __construct(
        private readonly Connection $db,
        private readonly RentalRepository$rentals,
        private readonly CopyAvailability $copies,
    ) {}

    public function execute(RentBookCommand $cmd): string
    {
        return $this->db->transactional(function () use ($cmd) {
            if (!$this->copies->claimAvailableCopy($cmd->copyId)) {
                throw new DomainException('Book copy is not available for rental.');
            }

            $active = $this->rentals->findActiveByCopyId($cmd->copyId);
            if ($active !== null) {
                throw new DomainException('Book copy is already rented.');
            }

            $rental = Rental::rent(
                RentalId::new(),
                new MemberId($cmd->memberId),
                new CopyId($cmd->copyId),
                new Period(new \DateTimeImmutable($cmd->startsAt), new \DateTimeImmutable($cmd->dueAt))
            );

            $this->rentals->save($rental);

            return $rental->id()->value;
        });
    }
}
