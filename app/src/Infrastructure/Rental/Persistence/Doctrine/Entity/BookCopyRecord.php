<?php

namespace App\Infrastructure\Rental\Persistence\Doctrine\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'book_copies')]
#[ORM\UniqueConstraint(name: 'uniq_copy_id', columns: ['copy_id'])]
class BookCopyRecord
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public ?int $id = null;

    #[ORM\Column(name: 'copy_id', length: 64)]
    public string $copyId;

    #[ORM\Column(length: 16)]
    public string $status; // AVAILABLE | RENTED
}
