<?php

namespace App\Controller\Frontend;

use App\Entity\Client;
use App\Service\ConsommationService;
use App\Service\StatistiqueService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/statistique')]
#[IsGranted('ROLE_USER')]
class StatistiqueController extends AbstractController
{
    #[Route('/', name: 'app_statistique_index')]
    public function index(
        ConsommationService $consoService,
        StatistiqueService $statService
    ): Response {
        /** @var Client $user */
        $user = $this->getUser();

        $tendances = $consoService->getTendances($user->getId());
        $economies = $consoService->calculerEconomies($user->getId());
        $moyenne = $statService->getMoyenneConsommation($user, 3);

        return $this->render('statistique/index.html.twig', [
            'tendances' => $tendances,
            'economies' => $economies,
            'moyenne' => $moyenne,
        ]);
    }
}
