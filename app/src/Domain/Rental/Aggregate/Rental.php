<?php

namespace App\Domain\Rental\Aggregate;

use App\Domain\Rental\Exception\DomainException;
use App\Domain\Rental\ValueObject\CopyId;
use App\Domain\Rental\ValueObject\MemberId;
use App\Domain\Rental\ValueObject\Period;
use App\Domain\Rental\ValueObject\RentalId;

final class Rental
{
    private const STATUS_ACTIVE = 'ACTIVE';
    private const STATUS_RETURNED = 'RETURNED';

    private function __construct(
        private RentalId $id,
        private MemberId $memberId,
        private CopyId $copyId,
        private string $status,
        private Period $period,
        private ?\DateTimeImmutable $returnedAt,
    ) {}

    public static function rent(RentalId $id, MemberId $memberId, CopyId $copyId, Period $period): self
    {
        return new self(
            id: $id,
            memberId: $memberId,
            copyId: $copyId,
            status: self::STATUS_ACTIVE,
            period: $period,
            returnedAt: null
        );
    }

    public function return(?\DateTimeImmutable $now = null): void
    {
        $now ??= new \DateTimeImmutable();

        if ($this->status === self::STATUS_RETURNED) {
            throw new DomainException('Rental is already returned.');
        }

        $this->status = self::STATUS_RETURNED;
        $this->returnedAt = $now;
    }

    public function id(): RentalId { return $this->id; }
    public function copyId(): CopyId { return $this->copyId; }
    public function status(): string { return $this->status; }
    public function period(): Period { return $this->period; }
    public function returnedAt(): ?\DateTimeImmutable { return $this->returnedAt; }
    public function memberId(): MemberId { return $this->memberId; }
}
