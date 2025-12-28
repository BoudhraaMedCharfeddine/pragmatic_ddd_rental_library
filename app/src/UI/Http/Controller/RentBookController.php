<?php

namespace App\UI\Http\Controller;

use App\Application\Rental\Command\RentBookCommand;
use App\Application\Rental\Service\RentBook;
use App\Domain\Rental\Exception\DomainException;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final class RentBookController extends AbstractController
{
    #[Route('/rentals', name: 'rent_book', methods: ['POST'])]
    public function __invoke(Request $request, RentBook $useCase): JsonResponse
    {
        $data = json_decode($request->getContent() ?: '{}', true);

        try {
            $id = $useCase->execute(new RentBookCommand(
                memberId: (string)($data['memberId'] ?? ''),
                copyId: (string)($data['copyId'] ?? ''),
                startsAt: (string)($data['startsAt'] ?? ''),
                dueAt: (string)($data['dueAt'] ?? ''),
            ));

            return $this->json(['rentalId' => $id], 201);
        } catch (DomainException|\InvalidArgumentException $e) {
            return $this->json(['error' => $e->getMessage()], 422);
        }
    }
}
