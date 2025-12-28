<?php

namespace App\Infrastructure\Rental\Persistence\Doctrine\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'rentals')]
#[ORM\Index(name: 'idx_rentals_copy_id', columns: ['copy_id'])]
#[ORM\Index(name: 'idx_rentals_status', columns: ['status'])]
class RentalRecord
{
    #[ORM\Id]
    #[ORM\Column(length: 36)]
    public string $id; // UUID string

    #[ORM\Column(name: 'member_id', length: 64)]
    public string $memberId;

    #[ORM\Column(name: 'copy_id', length: 64)]
    public string $copyId;

    #[ORM\Column(length: 16)]
    public string $status; // ACTIVE | RETURNED

    #[ORM\Column(name: 'starts_at', type: 'datetime_immutable')]
    public \DateTimeImmutable $startsAt;

    #[ORM\Column(name: 'due_at', type: 'datetime_immutable')]
    public \DateTimeImmutable $dueAt;

    #[ORM\Column(name: 'returned_at', type: 'datetime_immutable', nullable: true)]
    public ?\DateTimeImmutable $returnedAt = null;
}
