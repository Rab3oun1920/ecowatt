<?php

namespace App\Controller\Frontend;

use App\Entity\Client;
use App\Repository\AppareilRepository;
use App\Repository\AlerteRepository;
use App\Repository\FactureRepository;
use App\Service\ConsommationService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_USER')]
class DashboardController extends AbstractController
{
    #[Route('/dashboard', name: 'app_dashboard')]
    public function index(
        AppareilRepository $appareilRepo,
        FactureRepository $factureRepo,
        AlerteRepository $alerteRepo,
        ConsommationService $consoService
    ): Response {
        // Redirection vers la page dashboard HTML
        return new RedirectResponse('/dashboard.html');
    }
}
