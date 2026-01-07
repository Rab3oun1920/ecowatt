<?php

namespace App\Controller\Api;

use App\Entity\Api\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/user', name: 'api_user_')]
class UserController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private UserPasswordHasherInterface $passwordHasher
    ) {
    }

    #[Route('/profile', name: 'profile', methods: ['GET'])]
    public function profile(): JsonResponse
    {
        $user = $this->getUser();
        if (!$user instanceof User) {
            return $this->json(['error' => 'Not authenticated'], Response::HTTP_UNAUTHORIZED);
        }

        return $this->json([
            'id' => $user->getId(),
            'email' => $user->getEmail(),
            'username' => $user->getUsername(),
            'firstName' => $user->getFirstName(),
            'lastName' => $user->getLastName(),
            'address' => $user->getAddress(),
            'roles' => $user->getRoles(),
            'createdAt' => $user->getCreatedAt()->format('Y-m-d H:i:s'),
            'devicesCount' => count($user->getDevices()),
            'billsCount' => count($user->getBills()),
        ]);
    }

    #[Route('/profile', name: 'update_profile', methods: ['PUT'])]
    public function updateProfile(Request $request): JsonResponse
    {
        $user = $this->getUser();
        if (!$user instanceof User) {
            return $this->json(['error' => 'Not authenticated'], Response::HTTP_UNAUTHORIZED);
        }

        $data = json_decode($request->getContent(), true);

        if (isset($data['firstName'])) {
            $user->setFirstName($data['firstName']);
        }

        if (isset($data['lastName'])) {
            $user->setLastName($data['lastName']);
        }

        if (isset($data['username'])) {
            // Check if username is already taken by another user
            $existingUser = $this->entityManager
                ->getRepository(User::class)
                ->findOneBy(['username' => $data['username']]);

            if ($existingUser && $existingUser->getId() !== $user->getId()) {
                return $this->json([
                    'error' => 'Username already taken'
                ], Response::HTTP_BAD_REQUEST);
            }

            $user->setUsername($data['username']);
        }

        if (isset($data['email'])) {
            // Check if email is already taken by another user
            $existingUser = $this->entityManager
                ->getRepository(User::class)
                ->findOneBy(['email' => $data['email']]);

            if ($existingUser && $existingUser->getId() !== $user->getId()) {
                return $this->json([
                    'error' => 'Email already taken'
                ], Response::HTTP_BAD_REQUEST);
            }

            $user->setEmail($data['email']);
        }

        if (isset($data['address'])) {
            $user->setAddress($data['address']);
        }

        $this->entityManager->flush();

        return $this->json([
            'message' => 'Profile updated successfully',
            'user' => [
                'id' => $user->getId(),
                'email' => $user->getEmail(),
                'username' => $user->getUsername(),
                'firstName' => $user->getFirstName(),
                'lastName' => $user->getLastName(),
                'address' => $user->getAddress(),
            ]
        ]);
    }

    #[Route('/change-password', name: 'change_password', methods: ['POST'])]
    public function changePassword(Request $request): JsonResponse
    {
        $user = $this->getUser();
        if (!$user instanceof User) {
            return $this->json(['error' => 'Not authenticated'], Response::HTTP_UNAUTHORIZED);
        }

        $data = json_decode($request->getContent(), true);

        if (!isset($data['currentPassword']) || !isset($data['newPassword'])) {
            return $this->json([
                'error' => 'Missing required fields: currentPassword, newPassword'
            ], Response::HTTP_BAD_REQUEST);
        }

        // Verify current password
        if (!$this->passwordHasher->isPasswordValid($user, $data['currentPassword'])) {
            return $this->json([
                'error' => 'Current password is incorrect'
            ], Response::HTTP_BAD_REQUEST);
        }

        // Hash and set new password
        $hashedPassword = $this->passwordHasher->hashPassword($user, $data['newPassword']);
        $user->setPassword($hashedPassword);

        $this->entityManager->flush();

        return $this->json([
            'message' => 'Password changed successfully'
        ]);
    }

    #[Route('/stats', name: 'stats', methods: ['GET'])]
    public function stats(): JsonResponse
    {
        $user = $this->getUser();
        if (!$user instanceof User) {
            return $this->json(['error' => 'Not authenticated'], Response::HTTP_UNAUTHORIZED);
        }

        $devices = $user->getDevices();
        $bills = $user->getBills();

        $activeDevices = 0;
        $totalPowerRating = 0;

        foreach ($devices as $device) {
            if ($device->getStatus() === 'ON') {
                $activeDevices++;
                $totalPowerRating += $device->getPowerRating();
            }
        }

        $unpaidBills = 0;
        $totalUnpaid = 0;

        foreach ($bills as $bill) {
            if ($bill->getStatus() === 'UNPAID') {
                $unpaidBills++;
                $totalUnpaid += $bill->getTotalAmount();
            }
        }

        return $this->json([
            'totalDevices' => count($devices),
            'activeDevices' => $activeDevices,
            'currentConsumption' => round($totalPowerRating, 2),
            'totalBills' => count($bills),
            'unpaidBills' => $unpaidBills,
            'totalUnpaid' => round($totalUnpaid, 2),
        ]);
    }
}
