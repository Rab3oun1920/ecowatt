<?php

namespace App\Controller\Admin;

use App\Repository\ClientRepository;
use App\Repository\FactureRepository;
use App\Repository\ConsommationEnergieRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin')]
#[IsGranted('ROLE_ADMIN')]
class AdminDashboardController extends AbstractController
{
    #[Route('/', name: 'app_admin_dashboard')]
    public function index(
        ClientRepository $clientRepo,
        FactureRepository $factureRepo,
        ConsommationEnergieRepository $consoRepo
    ): Response {
        $stats = [
            'totalClients' => $clientRepo->countAll(),
            'facturesEnAttente' => $factureRepo->countByStatut('en_attente'),
            'facturesEnRetard' => $factureRepo->countByStatut('en_retard'),
        ];

        return $this->render('admin/dashboard/index.html.twig', [
            'stats' => $stats,
        ]);
    }
}
