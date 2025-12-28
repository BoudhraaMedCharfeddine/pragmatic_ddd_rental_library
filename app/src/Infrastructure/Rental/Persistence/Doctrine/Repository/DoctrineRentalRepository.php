<?php

namespace App\Infrastructure\Rental\Persistence\Doctrine\Repository;

use App\Domain\Rental\Aggregate\Rental;
use App\Domain\Rental\Port\RentalRepository;
use App\Domain\Rental\ValueObject\CopyId;
use App\Domain\Rental\ValueObject\MemberId;
use App\Domain\Rental\ValueObject\Period;
use App\Domain\Rental\ValueObject\RentalId;
use App\Infrastructure\Rental\Persistence\Doctrine\Entity\RentalRecord;
use Doctrine\ORM\EntityManagerInterface;

final class DoctrineRentalRepository implements RentalRepository
{
    public function __construct(private readonly EntityManagerInterface $em) {}

    public function save(Rental $rental): void
    {
        $id = $rental->id()->value;

        /** @var RentalRecord|null $record */
        $record = $this->em->find(RentalRecord::class, $id);

        if (!$record) {
            $record = new RentalRecord();
            $record->id = $id;
            $this->em->persist($record);
        }

        // Pragmatic mapping via reflection to keep domain free from persistence concerns
        $ref = new \ReflectionClass($rental);
        foreach (['memberId','copyId','status','period','returnedAt'] as $propName) {
            $p = $ref->getProperty($propName);
            $p->setAccessible(true);
            $$propName = $p->getValue($rental);
        }

        /** @var MemberId $memberId */
        /** @var CopyId $copyId */
        /** @var Period $period */

        $record->memberId = $memberId->value;
        $record->copyId = $copyId->value;
        $record->status = (string) $status;
        $record->startsAt = $period->startsAt;
        $record->dueAt = $period->dueAt;
        $record->returnedAt = $returnedAt;

        $this->em->flush();
    }

    public function get(RentalId $id): ?Rental
    {
        /** @var RentalRecord|null $record */
        $record = $this->em->find(RentalRecord::class, $id->value);
        if (!$record) {
            return null;
        }

        // Rehydrate using the private constructor (reflection)
        $ref = new \ReflectionClass(Rental::class);
        $ctor = $ref->getConstructor();
        $ctor->setAccessible(true);

        /** @var Rental $rental */
        $rental = $ref->newInstanceWithoutConstructor();
        $ctor->invoke(
            $rental,
            new RentalId($record->id),
            new MemberId($record->memberId),
            new CopyId($record->copyId),
            $record->status,
            new Period($record->startsAt, $record->dueAt),
            $record->returnedAt
        );

        return $rental;
    }

    public function findActiveByCopyId(string $copyId): ?Rental
    {
        $qb = $this->em->createQueryBuilder();
        $qb->select('r')
            ->from(RentalRecord::class, 'r')
            ->where('r.copyId = :copyId')
            ->andWhere('r.status = :status')
            ->setParameter('copyId', $copyId)
            ->setParameter('status', 'ACTIVE')
            ->setMaxResults(1);

        /** @var RentalRecord|null $record */
        $record = $qb->getQuery()->getOneOrNullResult();
        if (!$record) {
            return null;
        }

        return $this->get(new RentalId($record->id));
    }
}
