<?php

namespace App\Controller\Admin;

use App\Repository\AppareilRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/appareil')]
#[IsGranted('ROLE_ADMIN')]
class AdminAppareilController extends AbstractController
{
    #[Route('/', name: 'app_admin_appareil_index')]
    public function index(AppareilRepository $appareilRepo): Response
    {
        return $this->render('admin/appareil/index.html.twig', [
            'appareils' => $appareilRepo->findAll(),
        ]);
    }

    #[Route('/stats', name: 'app_admin_appareil_stats')]
    public function stats(AppareilRepository $appareilRepo): Response
    {
        $stats = [
            'total' => count($appareilRepo->findAll()),
            'allumes' => $appareilRepo->countByStatut('allume'),
            'eteints' => $appareilRepo->countByStatut('eteint'),
            'veille' => $appareilRepo->countByStatut('veille'),
        ];

        return $this->render('admin/appareil/stats.html.twig', [
            'stats' => $stats,
        ]);
    }
}
