<?php

namespace App\Controller\Api;

use App\Entity\Api\User;
use App\Entity\Api\Admin;
use App\Entity\Api\Device;
use App\Entity\Api\Bill;
use App\Entity\Api\Alert;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/admin', name: 'api_admin_')]
class AdminController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $entityManager
    ) {
    }

    private function checkAdmin(): ?JsonResponse
    {
        $user = $this->getUser();
        if (!$user instanceof User) {
            return $this->json(['error' => 'Not authenticated'], Response::HTTP_UNAUTHORIZED);
        }

        if (!in_array('ROLE_ADMIN', $user->getRoles())) {
            return $this->json(['error' => 'Admin access required'], Response::HTTP_FORBIDDEN);
        }

        return null;
    }

    #[Route('/stats', name: 'stats', methods: ['GET'])]
    public function stats(): JsonResponse
    {
        if ($error = $this->checkAdmin()) {
            return $error;
        }

        $userRepo = $this->entityManager->getRepository(User::class);
        $deviceRepo = $this->entityManager->getRepository(Device::class);
        $billRepo = $this->entityManager->getRepository(Bill::class);
        $alertRepo = $this->entityManager->getRepository(Alert::class);

        $totalUsers = $userRepo->count([]);
        $totalDevices = $deviceRepo->count([]);
        $totalBills = $billRepo->count([]);
        $totalAlerts = $alertRepo->count([]);

        // Active users (users with at least one device ON)
        $activeUsers = $userRepo->createQueryBuilder('u')
            ->select('COUNT(DISTINCT u.id)')
            ->leftJoin('u.devices', 'd')
            ->where('d.status = :status')
            ->setParameter('status', 'ON')
            ->getQuery()
            ->getSingleScalarResult();

        // Total consumption
        $activeDevices = $deviceRepo->findBy(['status' => 'ON']);
        $totalConsumption = 0;
        $activeDevicesCount = 0;
        foreach ($activeDevices as $device) {
            $totalConsumption += $device->getPowerRating();
            $activeDevicesCount++;
        }

        // Total revenue
        $totalRevenue = $billRepo->createQueryBuilder('b')
            ->select('SUM(b.totalAmount)')
            ->where('b.status = :status')
            ->setParameter('status', 'paid')
            ->getQuery()
            ->getSingleScalarResult() ?? 0;

        return $this->json([
            'totalUsers' => $totalUsers,
            'totalDevices' => $totalDevices,
            'totalBills' => $totalBills,
            'totalAlerts' => $totalAlerts,
            'totalConsumption' => round($totalConsumption, 2),
            'activeUsers' => $activeUsers,
            'activeDevices' => $activeDevicesCount,
            'totalRevenue' => round($totalRevenue, 2),
            'avgConsumption' => $totalUsers > 0 ? round($totalConsumption / $totalUsers, 2) : 0
        ]);
    }

    #[Route('/users', name: 'users_list', methods: ['GET'])]
    public function listUsers(): JsonResponse
    {
        if ($error = $this->checkAdmin()) {
            return $error;
        }

        $users = $this->entityManager->getRepository(User::class)->findAll();
        $data = [];

        foreach ($users as $user) {
            $data[] = [
                'id' => $user->getId(),
                'email' => $user->getEmail(),
                'username' => $user->getUsername(),
                'firstName' => $user->getFirstName(),
                'lastName' => $user->getLastName(),
                'address' => $user->getAddress(),
                'roles' => $user->getRoles(),
                'devicesCount' => $user->getDevices()->count(),
                'createdAt' => $user->getCreatedAt()->format('Y-m-d H:i:s')
            ];
        }

        return $this->json($data);
    }

    #[Route('/users/{id}', name: 'user_show', methods: ['GET'])]
    public function showUser(int $id): JsonResponse
    {
        if ($error = $this->checkAdmin()) {
            return $error;
        }

        $user = $this->entityManager->getRepository(User::class)->find($id);

        if (!$user) {
            return $this->json(['error' => 'User not found'], Response::HTTP_NOT_FOUND);
        }

        return $this->json([
            'id' => $user->getId(),
            'email' => $user->getEmail(),
            'username' => $user->getUsername(),
            'firstName' => $user->getFirstName(),
            'lastName' => $user->getLastName(),
            'address' => $user->getAddress(),
            'roles' => $user->getRoles(),
            'devicesCount' => $user->getDevices()->count(),
            'billsCount' => $user->getBills()->count(),
            'createdAt' => $user->getCreatedAt()->format('Y-m-d H:i:s')
        ]);
    }

    #[Route('/users', name: 'user_create', methods: ['POST'])]
    public function createUser(Request $request): JsonResponse
    {
        if ($error = $this->checkAdmin()) {
            return $error;
        }

        $data = json_decode($request->getContent(), true);

        if (!isset($data['email'], $data['username'], $data['password'], $data['firstName'], $data['lastName'])) {
            return $this->json([
                'error' => 'Missing required fields: email, username, password, firstName, lastName'
            ], Response::HTTP_BAD_REQUEST);
        }

        // Check if email already exists
        $existingUser = $this->entityManager->getRepository(User::class)->findOneBy(['email' => $data['email']]);
        if ($existingUser) {
            return $this->json(['error' => 'Email already exists'], Response::HTTP_BAD_REQUEST);
        }

        // Check if username already exists
        $existingUser = $this->entityManager->getRepository(User::class)->findOneBy(['username' => $data['username']]);
        if ($existingUser) {
            return $this->json(['error' => 'Username already exists'], Response::HTTP_BAD_REQUEST);
        }

        $user = new User();
        $user->setEmail($data['email']);
        $user->setUsername($data['username']);
        $user->setFirstName($data['firstName']);
        $user->setLastName($data['lastName']);

        if (isset($data['address'])) {
            $user->setAddress($data['address']);
        }

        // Hash password
        $hashedPassword = password_hash($data['password'], PASSWORD_BCRYPT);
        $user->setPassword($hashedPassword);

        // Set roles
        if (isset($data['isAdmin']) && $data['isAdmin']) {
            $user->setRoles(['ROLE_USER', 'ROLE_ADMIN']);
        } else {
            $user->setRoles(['ROLE_USER']);
        }

        $this->entityManager->persist($user);
        $this->entityManager->flush();

        return $this->json([
            'message' => 'User created successfully',
            'user' => [
                'id' => $user->getId(),
                'email' => $user->getEmail(),
                'username' => $user->getUsername(),
                'firstName' => $user->getFirstName(),
                'lastName' => $user->getLastName(),
                'roles' => $user->getRoles(),
            ]
        ], Response::HTTP_CREATED);
    }

    #[Route('/users/{id}', name: 'user_update', methods: ['PUT'])]
    public function updateUser(int $id, Request $request): JsonResponse
    {
        if ($error = $this->checkAdmin()) {
            return $error;
        }

        $user = $this->entityManager->getRepository(User::class)->find($id);

        if (!$user) {
            return $this->json(['error' => 'User not found'], Response::HTTP_NOT_FOUND);
        }

        $data = json_decode($request->getContent(), true);

        if (isset($data['email'])) {
            // Check if email is taken by another user
            $existingUser = $this->entityManager->getRepository(User::class)->findOneBy(['email' => $data['email']]);
            if ($existingUser && $existingUser->getId() !== $user->getId()) {
                return $this->json(['error' => 'Email already exists'], Response::HTTP_BAD_REQUEST);
            }
            $user->setEmail($data['email']);
        }

        if (isset($data['username'])) {
            $existingUser = $this->entityManager->getRepository(User::class)->findOneBy(['username' => $data['username']]);
            if ($existingUser && $existingUser->getId() !== $user->getId()) {
                return $this->json(['error' => 'Username already exists'], Response::HTTP_BAD_REQUEST);
            }
            $user->setUsername($data['username']);
        }

        if (isset($data['firstName'])) {
            $user->setFirstName($data['firstName']);
        }

        if (isset($data['lastName'])) {
            $user->setLastName($data['lastName']);
        }

        if (isset($data['address'])) {
            $user->setAddress($data['address']);
        }

        if (isset($data['password']) && !empty($data['password'])) {
            $hashedPassword = password_hash($data['password'], PASSWORD_BCRYPT);
            $user->setPassword($hashedPassword);
        }

        if (isset($data['isAdmin'])) {
            if ($data['isAdmin']) {
                $user->setRoles(['ROLE_USER', 'ROLE_ADMIN']);
            } else {
                $user->setRoles(['ROLE_USER']);
            }
        }

        $this->entityManager->flush();

        return $this->json([
            'message' => 'User updated successfully',
            'user' => [
                'id' => $user->getId(),
                'email' => $user->getEmail(),
                'username' => $user->getUsername(),
                'firstName' => $user->getFirstName(),
                'lastName' => $user->getLastName(),
                'roles' => $user->getRoles(),
            ]
        ]);
    }

    #[Route('/users/{id}', name: 'user_delete', methods: ['DELETE'])]
    public function deleteUser(int $id): JsonResponse
    {
        if ($error = $this->checkAdmin()) {
            return $error;
        }

        $user = $this->entityManager->getRepository(User::class)->find($id);

        if (!$user) {
            return $this->json(['error' => 'User not found'], Response::HTTP_NOT_FOUND);
        }

        // Prevent admin from deleting themselves
        if ($user->getId() === $this->getUser()->getId()) {
            return $this->json(['error' => 'Cannot delete yourself'], Response::HTTP_BAD_REQUEST);
        }

        $this->entityManager->remove($user);
        $this->entityManager->flush();

        return $this->json(['message' => 'User deleted successfully']);
    }

    #[Route('/devices', name: 'devices_list', methods: ['GET'])]
    public function listDevices(): JsonResponse
    {
        if ($error = $this->checkAdmin()) {
            return $error;
        }

        $devices = $this->entityManager->getRepository(Device::class)->findAll();
        $data = [];

        foreach ($devices as $device) {
            $data[] = [
                'id' => $device->getId(),
                'name' => $device->getName(),
                'type' => $device->getType(),
                'status' => $device->getStatus(),
                'powerRating' => $device->getPowerRating(),
                'location' => $device->getLocation(),
                'user' => [
                    'id' => $device->getUser()->getId(),
                    'email' => $device->getUser()->getEmail(),
                    'name' => $device->getUser()->getFirstName() . ' ' . $device->getUser()->getLastName()
                ]
            ];
        }

        return $this->json($data);
    }

    #[Route('/devices/{id}', name: 'device_show', methods: ['GET'])]
    public function showDevice(int $id): JsonResponse
    {
        if ($error = $this->checkAdmin()) {
            return $error;
        }

        $device = $this->entityManager->getRepository(Device::class)->find($id);

        if (!$device) {
            return $this->json(['error' => 'Device not found'], Response::HTTP_NOT_FOUND);
        }

        return $this->json([
            'id' => $device->getId(),
            'name' => $device->getName(),
            'type' => $device->getType(),
            'status' => $device->getStatus(),
            'powerRating' => $device->getPowerRating(),
            'location' => $device->getLocation(),
            'user' => [
                'id' => $device->getUser()->getId(),
                'email' => $device->getUser()->getEmail(),
                'name' => $device->getUser()->getFirstName() . ' ' . $device->getUser()->getLastName()
            ]
        ]);
    }

    #[Route('/devices', name: 'device_create', methods: ['POST'])]
    public function createDevice(Request $request): JsonResponse
    {
        if ($error = $this->checkAdmin()) {
            return $error;
        }

        $data = json_decode($request->getContent(), true);

        if (!isset($data['name'], $data['type'], $data['powerRating'], $data['userId'])) {
            return $this->json([
                'error' => 'Missing required fields: name, type, powerRating, userId'
            ], Response::HTTP_BAD_REQUEST);
        }

        $user = $this->entityManager->getRepository(User::class)->find($data['userId']);
        if (!$user) {
            return $this->json(['error' => 'User not found'], Response::HTTP_NOT_FOUND);
        }

        $device = new Device();
        $device->setName($data['name']);
        $device->setType($data['type']);
        $device->setPowerRating($data['powerRating']);
        $device->setUser($user);

        if (isset($data['location'])) {
            $device->setLocation($data['location']);
        }

        if (isset($data['status'])) {
            $device->setStatus($data['status']);
        } else {
            $device->setStatus('OFF');
        }

        $this->entityManager->persist($device);
        $this->entityManager->flush();

        return $this->json([
            'message' => 'Device created successfully',
            'device' => [
                'id' => $device->getId(),
                'name' => $device->getName(),
                'type' => $device->getType(),
                'status' => $device->getStatus(),
                'powerRating' => $device->getPowerRating(),
                'location' => $device->getLocation(),
            ]
        ], Response::HTTP_CREATED);
    }

    #[Route('/devices/{id}', name: 'device_update', methods: ['PUT'])]
    public function updateDevice(int $id, Request $request): JsonResponse
    {
        if ($error = $this->checkAdmin()) {
            return $error;
        }

        $device = $this->entityManager->getRepository(Device::class)->find($id);

        if (!$device) {
            return $this->json(['error' => 'Device not found'], Response::HTTP_NOT_FOUND);
        }

        $data = json_decode($request->getContent(), true);

        if (isset($data['name'])) {
            $device->setName($data['name']);
        }

        if (isset($data['type'])) {
            $device->setType($data['type']);
        }

        if (isset($data['powerRating'])) {
            $device->setPowerRating($data['powerRating']);
        }

        if (isset($data['location'])) {
            $device->setLocation($data['location']);
        }

        if (isset($data['status'])) {
            $device->setStatus($data['status']);
        }

        if (isset($data['userId'])) {
            $user = $this->entityManager->getRepository(User::class)->find($data['userId']);
            if (!$user) {
                return $this->json(['error' => 'User not found'], Response::HTTP_NOT_FOUND);
            }
            $device->setUser($user);
        }

        $this->entityManager->flush();

        return $this->json([
            'message' => 'Device updated successfully',
            'device' => [
                'id' => $device->getId(),
                'name' => $device->getName(),
                'type' => $device->getType(),
                'status' => $device->getStatus(),
                'powerRating' => $device->getPowerRating(),
                'location' => $device->getLocation(),
            ]
        ]);
    }

    #[Route('/devices/{id}', name: 'device_delete', methods: ['DELETE'])]
    public function deleteDevice(int $id): JsonResponse
    {
        if ($error = $this->checkAdmin()) {
            return $error;
        }

        $device = $this->entityManager->getRepository(Device::class)->find($id);

        if (!$device) {
            return $this->json(['error' => 'Device not found'], Response::HTTP_NOT_FOUND);
        }

        $this->entityManager->remove($device);
        $this->entityManager->flush();

        return $this->json(['message' => 'Device deleted successfully']);
    }

    #[Route('/bills', name: 'bills_list', methods: ['GET'])]
    public function listBills(): JsonResponse
    {
        if ($error = $this->checkAdmin()) {
            return $error;
        }

        $bills = $this->entityManager->getRepository(Bill::class)->findAll();
        $data = [];

        foreach ($bills as $bill) {
            $data[] = [
                'id' => $bill->getId(),
                'user' => [
                    'id' => $bill->getUser()->getId(),
                    'email' => $bill->getUser()->getEmail(),
                    'name' => $bill->getUser()->getFirstName() . ' ' . $bill->getUser()->getLastName()
                ],
                'period' => $bill->getPeriod(),
                'totalAmount' => $bill->getTotalAmount(),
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

    #[Route('/bills/{id}', name: 'bill_show', methods: ['GET'])]
    public function showBill(int $id): JsonResponse
    {
        if ($error = $this->checkAdmin()) {
            return $error;
        }

        $bill = $this->entityManager->getRepository(Bill::class)->find($id);

        if (!$bill) {
            return $this->json(['error' => 'Bill not found'], Response::HTTP_NOT_FOUND);
        }

        return $this->json([
            'id' => $bill->getId(),
            'user' => [
                'id' => $bill->getUser()->getId(),
                'email' => $bill->getUser()->getEmail(),
                'name' => $bill->getUser()->getFirstName() . ' ' . $bill->getUser()->getLastName()
            ],
            'period' => $bill->getPeriod(),
            'totalAmount' => $bill->getTotalAmount(),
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

    #[Route('/bills', name: 'bill_create', methods: ['POST'])]
    public function createBill(Request $request): JsonResponse
    {
        if ($error = $this->checkAdmin()) {
            return $error;
        }

        $data = json_decode($request->getContent(), true);

        if (!isset($data['userId'], $data['period'], $data['totalAmount'])) {
            return $this->json([
                'error' => 'Missing required fields: userId, period, totalAmount'
            ], Response::HTTP_BAD_REQUEST);
        }

        $user = $this->entityManager->getRepository(User::class)->find($data['userId']);
        if (!$user) {
            return $this->json(['error' => 'User not found'], Response::HTTP_NOT_FOUND);
        }

        $bill = new Bill();
        $bill->setUser($user);
        $bill->setPeriod($data['period']);
        $bill->setTotalAmount($data['totalAmount']);
        $bill->setStatus($data['status'] ?? 'UNPAID');

        $this->entityManager->persist($bill);
        $this->entityManager->flush();

        return $this->json([
            'message' => 'Bill created successfully',
            'bill' => [
                'id' => $bill->getId(),
                'period' => $bill->getPeriod(),
                'totalAmount' => $bill->getTotalAmount(),
                'status' => $bill->getStatus(),
            ]
        ], Response::HTTP_CREATED);
    }

    #[Route('/bills/{id}', name: 'bill_update', methods: ['PUT'])]
    public function updateBill(int $id, Request $request): JsonResponse
    {
        if ($error = $this->checkAdmin()) {
            return $error;
        }

        $bill = $this->entityManager->getRepository(Bill::class)->find($id);

        if (!$bill) {
            return $this->json(['error' => 'Bill not found'], Response::HTTP_NOT_FOUND);
        }

        $data = json_decode($request->getContent(), true);

        if (isset($data['userId'])) {
            $user = $this->entityManager->getRepository(User::class)->find($data['userId']);
            if (!$user) {
                return $this->json(['error' => 'User not found'], Response::HTTP_NOT_FOUND);
            }
            $bill->setUser($user);
        }

        if (isset($data['period'])) {
            $bill->setPeriod($data['period']);
        }

        if (isset($data['totalAmount'])) {
            $bill->setTotalAmount($data['totalAmount']);
        }

        if (isset($data['status'])) {
            $bill->setStatus($data['status']);
        }

        $this->entityManager->flush();

        return $this->json([
            'message' => 'Bill updated successfully',
            'bill' => [
                'id' => $bill->getId(),
                'period' => $bill->getPeriod(),
                'totalAmount' => $bill->getTotalAmount(),
                'status' => $bill->getStatus(),
            ]
        ]);
    }

    #[Route('/bills/{id}', name: 'bill_delete', methods: ['DELETE'])]
    public function deleteBill(int $id): JsonResponse
    {
        if ($error = $this->checkAdmin()) {
            return $error;
        }

        $bill = $this->entityManager->getRepository(Bill::class)->find($id);

        if (!$bill) {
            return $this->json(['error' => 'Bill not found'], Response::HTTP_NOT_FOUND);
        }

        $this->entityManager->remove($bill);
        $this->entityManager->flush();

        return $this->json(['message' => 'Bill deleted successfully']);
    }

    #[Route('/alerts', name: 'alerts_list', methods: ['GET'])]
    public function listAlerts(): JsonResponse
    {
        if ($error = $this->checkAdmin()) {
            return $error;
        }

        $alerts = $this->entityManager->getRepository(Alert::class)->findAll();
        $data = [];

        foreach ($alerts as $alert) {
            $data[] = [
                'id' => $alert->getId(),
                'type' => $alert->getType(),
                'message' => $alert->getMessage(),
                'severity' => $alert->getSeverity(),
                'status' => $alert->getStatus(),
                'user' => [
                    'id' => $alert->getUser()->getId(),
                    'email' => $alert->getUser()->getEmail()
                ],
                'createdAt' => $alert->getCreatedAt()->format('Y-m-d H:i:s')
            ];
        }

        return $this->json($data);
    }

    #[Route('/alerts/{id}/resolve', name: 'alert_resolve', methods: ['POST'])]
    public function resolveAlert(int $id): JsonResponse
    {
        if ($error = $this->checkAdmin()) {
            return $error;
        }

        $alert = $this->entityManager->getRepository(Alert::class)->find($id);

        if (!$alert) {
            return $this->json(['error' => 'Alert not found'], Response::HTTP_NOT_FOUND);
        }

        $alert->setStatus('resolved');
        $this->entityManager->flush();

        return $this->json(['message' => 'Alert resolved successfully']);
    }

    #[Route('/alerts/{id}', name: 'alert_delete', methods: ['DELETE'])]
    public function deleteAlert(int $id): JsonResponse
    {
        if ($error = $this->checkAdmin()) {
            return $error;
        }

        $alert = $this->entityManager->getRepository(Alert::class)->find($id);

        if (!$alert) {
            return $this->json(['error' => 'Alert not found'], Response::HTTP_NOT_FOUND);
        }

        $this->entityManager->remove($alert);
        $this->entityManager->flush();

        return $this->json(['message' => 'Alert deleted successfully']);
    }
}
