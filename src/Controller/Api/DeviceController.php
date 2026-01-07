<?php

namespace App\Controller\Api;

use App\Entity\Api\Device;
use App\Entity\Api\User;
use App\Entity\Api\History;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/devices', name: 'api_devices_')]
class DeviceController extends AbstractController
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

        $devices = $user->getDevices();
        $data = [];

        foreach ($devices as $device) {
            $data[] = [
                'id' => $device->getId(),
                'name' => $device->getName(),
                'type' => $device->getType(),
                'status' => $device->getStatus(),
                'powerRating' => $device->getPowerRating(),
                'location' => $device->getLocation(),
            ];
        }

        return $this->json($data);
    }

    #[Route('/{id}', name: 'show', methods: ['GET'])]
    public function show(int $id): JsonResponse
    {
        $user = $this->getUser();
        if (!$user instanceof User) {
            return $this->json(['error' => 'Not authenticated'], Response::HTTP_UNAUTHORIZED);
        }

        $device = $this->entityManager->getRepository(Device::class)->find($id);

        if (!$device || $device->getUser() !== $user) {
            return $this->json(['error' => 'Device not found'], Response::HTTP_NOT_FOUND);
        }

        return $this->json([
            'id' => $device->getId(),
            'name' => $device->getName(),
            'type' => $device->getType(),
            'status' => $device->getStatus(),
            'powerRating' => $device->getPowerRating(),
            'location' => $device->getLocation(),
        ]);
    }

    #[Route('', name: 'create', methods: ['POST'])]
    public function create(Request $request): JsonResponse
    {
        $user = $this->getUser();
        if (!$user instanceof User) {
            return $this->json(['error' => 'Not authenticated'], Response::HTTP_UNAUTHORIZED);
        }

        $data = json_decode($request->getContent(), true);

        if (!$data || !isset($data['name'], $data['type'], $data['powerRating'])) {
            return $this->json([
                'error' => 'Missing required fields: name, type, powerRating'
            ], Response::HTTP_BAD_REQUEST);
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
        }

        $this->entityManager->persist($device);

        // Create history entry
        $history = new History();
        $history->setUser($user);
        $history->setAction('Device created: ' . $data['name']);
        $history->setDeviceId($device->getId());
        $this->entityManager->persist($history);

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

    #[Route('/{id}', name: 'update', methods: ['PUT'])]
    public function update(int $id, Request $request): JsonResponse
    {
        $user = $this->getUser();
        if (!$user instanceof User) {
            return $this->json(['error' => 'Not authenticated'], Response::HTTP_UNAUTHORIZED);
        }

        $device = $this->entityManager->getRepository(Device::class)->find($id);

        if (!$device || $device->getUser() !== $user) {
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

    #[Route('/{id}', name: 'delete', methods: ['DELETE'])]
    public function delete(int $id): JsonResponse
    {
        $user = $this->getUser();
        if (!$user instanceof User) {
            return $this->json(['error' => 'Not authenticated'], Response::HTTP_UNAUTHORIZED);
        }

        $device = $this->entityManager->getRepository(Device::class)->find($id);

        if (!$device || $device->getUser() !== $user) {
            return $this->json(['error' => 'Device not found'], Response::HTTP_NOT_FOUND);
        }

        $this->entityManager->remove($device);
        $this->entityManager->flush();

        return $this->json([
            'message' => 'Device deleted successfully'
        ]);
    }

    #[Route('/{id}/toggle', name: 'toggle', methods: ['POST'])]
    public function toggle(int $id): JsonResponse
    {
        $user = $this->getUser();
        if (!$user instanceof User) {
            return $this->json(['error' => 'Not authenticated'], Response::HTTP_UNAUTHORIZED);
        }

        $device = $this->entityManager->getRepository(Device::class)->find($id);

        if (!$device || $device->getUser() !== $user) {
            return $this->json(['error' => 'Device not found'], Response::HTTP_NOT_FOUND);
        }

        $newStatus = match ($device->getStatus()) {
            'ON' => 'OFF',
            'OFF' => 'ON',
            'STANDBY' => 'ON',
            default => 'OFF'
        };

        $device->setStatus($newStatus);

        // Create history entry
        $history = new History();
        $history->setUser($user);
        $history->setAction('Device toggled to ' . $newStatus . ': ' . $device->getName());
        $history->setDeviceId($device->getId());
        $this->entityManager->persist($history);

        $this->entityManager->flush();

        return $this->json([
            'message' => 'Device toggled successfully',
            'device' => [
                'id' => $device->getId(),
                'name' => $device->getName(),
                'status' => $device->getStatus(),
            ]
        ]);
    }

    #[Route('/{id}/consumption', name: 'consumption', methods: ['GET'])]
    public function consumption(int $id): JsonResponse
    {
        $user = $this->getUser();
        if (!$user instanceof User) {
            return $this->json(['error' => 'Not authenticated'], Response::HTTP_UNAUTHORIZED);
        }

        $device = $this->entityManager->getRepository(Device::class)->find($id);

        if (!$device || $device->getUser() !== $user) {
            return $this->json(['error' => 'Device not found'], Response::HTTP_NOT_FOUND);
        }

        $consumptions = $device->getConsumptions();
        $data = [];

        foreach ($consumptions as $consumption) {
            $data[] = [
                'id' => $consumption->getId(),
                'value' => $consumption->getConsumptionValue(),
                'cost' => $consumption->getCost(),
                'timestamp' => $consumption->getTimestamp()->format('Y-m-d H:i:s'),
            ];
        }

        return $this->json($data);
    }
}
