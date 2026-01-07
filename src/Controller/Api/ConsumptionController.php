<?php

namespace App\Controller\Api;

use App\Entity\Api\Consumption;
use App\Entity\Api\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/consumption', name: 'api_consumption_')]
class ConsumptionController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $entityManager
    ) {
    }

    #[Route('/current', name: 'current', methods: ['GET'])]
    public function current(): JsonResponse
    {
        $user = $this->getUser();
        if (!$user instanceof User) {
            return $this->json(['error' => 'Not authenticated'], Response::HTTP_UNAUTHORIZED);
        }

        $totalConsumption = 0;
        $deviceCount = 0;

        foreach ($user->getDevices() as $device) {
            if ($device->getStatus() === 'ON') {
                $deviceCount++;
                $totalConsumption += $device->getPowerRating();
            }
        }

        return $this->json([
            'current' => round($totalConsumption, 2),
            'activeDevices' => $deviceCount,
            'timestamp' => (new \DateTime())->format('Y-m-d H:i:s')
        ]);
    }

    #[Route('/today', name: 'today', methods: ['GET'])]
    public function today(): JsonResponse
    {
        $user = $this->getUser();
        if (!$user instanceof User) {
            return $this->json(['error' => 'Not authenticated'], Response::HTTP_UNAUTHORIZED);
        }

        $today = new \DateTime('today');
        $total = $this->getConsumptionForPeriod($user, $today, new \DateTime());

        return $this->json([
            'period' => 'today',
            'total' => round($total, 2),
            'unit' => 'kWh',
            'date' => $today->format('Y-m-d')
        ]);
    }

    #[Route('/week', name: 'week', methods: ['GET'])]
    public function week(): JsonResponse
    {
        $user = $this->getUser();
        if (!$user instanceof User) {
            return $this->json(['error' => 'Not authenticated'], Response::HTTP_UNAUTHORIZED);
        }

        $weekStart = new \DateTime('monday this week');
        $total = $this->getConsumptionForPeriod($user, $weekStart, new \DateTime());

        $dailyData = [];
        for ($i = 0; $i < 7; $i++) {
            $day = clone $weekStart;
            $day->modify("+$i days");
            $dayEnd = clone $day;
            $dayEnd->setTime(23, 59, 59);

            $dailyConsumption = $this->getConsumptionForPeriod($user, $day, $dayEnd);
            $dailyData[] = [
                'date' => $day->format('Y-m-d'),
                'day' => $day->format('l'),
                'consumption' => round($dailyConsumption, 2)
            ];
        }

        return $this->json([
            'period' => 'week',
            'total' => round($total, 2),
            'unit' => 'kWh',
            'daily' => $dailyData
        ]);
    }

    #[Route('/month', name: 'month', methods: ['GET'])]
    public function month(): JsonResponse
    {
        $user = $this->getUser();
        if (!$user instanceof User) {
            return $this->json(['error' => 'Not authenticated'], Response::HTTP_UNAUTHORIZED);
        }

        $monthStart = new \DateTime('first day of this month');
        $total = $this->getConsumptionForPeriod($user, $monthStart, new \DateTime());

        return $this->json([
            'period' => 'month',
            'total' => round($total, 2),
            'unit' => 'kWh',
            'month' => $monthStart->format('F Y')
        ]);
    }

    #[Route('/period', name: 'period', methods: ['GET'])]
    public function period(Request $request): JsonResponse
    {
        $user = $this->getUser();
        if (!$user instanceof User) {
            return $this->json(['error' => 'Not authenticated'], Response::HTTP_UNAUTHORIZED);
        }

        $start = $request->query->get('start');
        $end = $request->query->get('end');

        if (!$start || !$end) {
            return $this->json([
                'error' => 'Missing required parameters: start, end'
            ], Response::HTTP_BAD_REQUEST);
        }

        try {
            $startDate = new \DateTime($start);
            $endDate = new \DateTime($end);
        } catch (\Exception $e) {
            return $this->json([
                'error' => 'Invalid date format'
            ], Response::HTTP_BAD_REQUEST);
        }

        $total = $this->getConsumptionForPeriod($user, $startDate, $endDate);

        return $this->json([
            'period' => 'custom',
            'start' => $startDate->format('Y-m-d'),
            'end' => $endDate->format('Y-m-d'),
            'total' => round($total, 2),
            'unit' => 'kWh'
        ]);
    }

    #[Route('/stats', name: 'stats', methods: ['GET'])]
    public function stats(): JsonResponse
    {
        $user = $this->getUser();
        if (!$user instanceof User) {
            return $this->json(['error' => 'Not authenticated'], Response::HTTP_UNAUTHORIZED);
        }

        $today = new \DateTime('today');
        $yesterday = new \DateTime('yesterday');
        $weekStart = new \DateTime('monday this week');
        $monthStart = new \DateTime('first day of this month');

        $todayConsumption = $this->getConsumptionForPeriod($user, $today, new \DateTime());
        $yesterdayConsumption = $this->getConsumptionForPeriod($user, $yesterday, clone $yesterday->setTime(23, 59, 59));
        $weekConsumption = $this->getConsumptionForPeriod($user, $weekStart, new \DateTime());
        $monthConsumption = $this->getConsumptionForPeriod($user, $monthStart, new \DateTime());

        return $this->json([
            'today' => round($todayConsumption, 2),
            'yesterday' => round($yesterdayConsumption, 2),
            'week' => round($weekConsumption, 2),
            'month' => round($monthConsumption, 2),
            'unit' => 'kWh',
            'currency' => 'EUR',
            'pricePerKwh' => 0.15
        ]);
    }

    #[Route('/compare', name: 'compare', methods: ['GET'])]
    public function compare(): JsonResponse
    {
        $user = $this->getUser();
        if (!$user instanceof User) {
            return $this->json(['error' => 'Not authenticated'], Response::HTTP_UNAUTHORIZED);
        }

        $thisMonth = new \DateTime('first day of this month');
        $lastMonth = new \DateTime('first day of last month');
        $lastMonthEnd = new \DateTime('last day of last month');

        $thisMonthConsumption = $this->getConsumptionForPeriod($user, $thisMonth, new \DateTime());
        $lastMonthConsumption = $this->getConsumptionForPeriod($user, $lastMonth, $lastMonthEnd);

        $difference = $thisMonthConsumption - $lastMonthConsumption;
        $percentageChange = $lastMonthConsumption > 0
            ? ($difference / $lastMonthConsumption) * 100
            : 0;

        return $this->json([
            'currentMonth' => round($thisMonthConsumption, 2),
            'previousMonth' => round($lastMonthConsumption, 2),
            'difference' => round($difference, 2),
            'percentageChange' => round($percentageChange, 2),
            'trend' => $difference > 0 ? 'increase' : 'decrease'
        ]);
    }

    private function getConsumptionForPeriod(User $user, \DateTime $start, \DateTime $end): float
    {
        $total = 0;

        foreach ($user->getDevices() as $device) {
            $consumptions = $this->entityManager
                ->getRepository(Consumption::class)
                ->createQueryBuilder('c')
                ->where('c.device = :device')
                ->andWhere('c.timestamp >= :start')
                ->andWhere('c.timestamp <= :end')
                ->setParameter('device', $device)
                ->setParameter('start', $start)
                ->setParameter('end', $end)
                ->getQuery()
                ->getResult();

            foreach ($consumptions as $consumption) {
                $total += $consumption->getConsumptionValue();
            }
        }

        return $total;
    }
}
