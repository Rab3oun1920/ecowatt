<?php

namespace App\Controller\Api;

use App\Entity\Api\Bill;
use App\Entity\Api\Payment;
use App\Entity\Api\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/bills', name: 'api_bills_')]
class BillController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $entityManager
    ) {
    }

    #[Route('', name: 'list', methods: ['GET'])]
    public function index(): JsonResponse
    {
        $user = $this->getUser();
        if (!$user instanceof User) {
            return $this->json(['error' => 'Not authenticated'], Response::HTTP_UNAUTHORIZED);
        }

        $bills = $user->getBills();
        $data = [];

        foreach ($bills as $bill) {
            $data[] = [
                'id' => $bill->getId(),
                'totalAmount' => $bill->getTotalAmount(),
                'period' => $bill->getPeriod(),
                'status' => $bill->getStatus(),
                'generatedAt' => $bill->getGeneratedAt()->format('Y-m-d H:i:s'),
                'payment' => $bill->getPayment() ? [
                    'id' => $bill->getPayment()->getId(),
                    'amount' => $bill->getPayment()->getAmount(),
                    'method' => $bill->getPayment()->getMethod(),
                    'status' => $bill->getPayment()->getStatus(),
                    'paidAt' => $bill->getPayment()->getPaidAt()?->format('Y-m-d H:i:s'),
                ] : null,
            ];
        }

        return $this->json($data);
    }

    #[Route('/stats', name: 'stats', methods: ['GET'])]
    public function stats(): JsonResponse
    {
        $user = $this->getUser();
        if (!$user instanceof User) {
            return $this->json(['error' => 'Not authenticated'], Response::HTTP_UNAUTHORIZED);
        }

        $bills = $user->getBills();
        $totalPaid = 0;
        $totalUnpaid = 0;
        $paidCount = 0;
        $unpaidCount = 0;

        foreach ($bills as $bill) {
            if ($bill->getStatus() === 'PAID') {
                $totalPaid += $bill->getTotalAmount();
                $paidCount++;
            } else {
                $totalUnpaid += $bill->getTotalAmount();
                $unpaidCount++;
            }
        }

        return $this->json([
            'totalPaid' => round($totalPaid, 2),
            'totalUnpaid' => round($totalUnpaid, 2),
            'paidCount' => $paidCount,
            'unpaidCount' => $unpaidCount,
            'totalBills' => count($bills),
        ]);
    }

    #[Route('/{id}', name: 'show', methods: ['GET'])]
    public function show(int $id): JsonResponse
    {
        $user = $this->getUser();
        if (!$user instanceof User) {
            return $this->json(['error' => 'Not authenticated'], Response::HTTP_UNAUTHORIZED);
        }

        $bill = $this->entityManager->getRepository(Bill::class)->find($id);

        if (!$bill || $bill->getUser() !== $user) {
            return $this->json(['error' => 'Bill not found'], Response::HTTP_NOT_FOUND);
        }

        return $this->json([
            'id' => $bill->getId(),
            'totalAmount' => $bill->getTotalAmount(),
            'period' => $bill->getPeriod(),
            'status' => $bill->getStatus(),
            'generatedAt' => $bill->getGeneratedAt()->format('Y-m-d H:i:s'),
            'payment' => $bill->getPayment() ? [
                'id' => $bill->getPayment()->getId(),
                'amount' => $bill->getPayment()->getAmount(),
                'method' => $bill->getPayment()->getMethod(),
                'status' => $bill->getPayment()->getStatus(),
                'paidAt' => $bill->getPayment()->getPaidAt()?->format('Y-m-d H:i:s'),
            ] : null,
        ]);
    }

    #[Route('/{id}/pay', name: 'pay', methods: ['POST'])]
    public function pay(int $id, Request $request): JsonResponse
    {
        $user = $this->getUser();
        if (!$user instanceof User) {
            return $this->json(['error' => 'Not authenticated'], Response::HTTP_UNAUTHORIZED);
        }

        $bill = $this->entityManager->getRepository(Bill::class)->find($id);

        if (!$bill || $bill->getUser() !== $user) {
            return $this->json(['error' => 'Bill not found'], Response::HTTP_NOT_FOUND);
        }

        if ($bill->getStatus() === 'PAID') {
            return $this->json(['error' => 'Bill already paid'], Response::HTTP_BAD_REQUEST);
        }

        $data = json_decode($request->getContent(), true);
        $paymentMethod = $data['method'] ?? 'CARD';

        // Create payment
        $payment = new Payment();
        $payment->setBill($bill);
        $payment->setAmount($bill->getTotalAmount());
        $payment->setMethod($paymentMethod);
        $payment->setStatus('COMPLETED');
        $payment->setPaidAt(new \DateTimeImmutable());

        $bill->setStatus('PAID');

        $this->entityManager->persist($payment);
        $this->entityManager->flush();

        return $this->json([
            'message' => 'Payment successful',
            'bill' => [
                'id' => $bill->getId(),
                'status' => $bill->getStatus(),
                'totalAmount' => $bill->getTotalAmount(),
            ],
            'payment' => [
                'id' => $payment->getId(),
                'amount' => $payment->getAmount(),
                'method' => $payment->getMethod(),
                'status' => $payment->getStatus(),
                'paidAt' => $payment->getPaidAt()->format('Y-m-d H:i:s'),
            ]
        ]);
    }
}
