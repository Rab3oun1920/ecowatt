<?php

namespace App\Controller\Admin;

use App\Repository\FactureRepository;
use App\Service\FacturationService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/facture')]
#[IsGranted('ROLE_ADMIN')]
class AdminFactureController extends AbstractController
{
    #[Route('/', name: 'app_admin_facture_index')]
    public function index(FactureRepository $factureRepo): Response
    {
        return $this->render('admin/facture/index.html.twig', [
            'factures' => $factureRepo->findAll(),
        ]);
    }

    #[Route('/generate', name: 'app_admin_facture_generate')]
    public function generate(FacturationService $facturationService): Response
    {
        // Dans une vraie application, ceci serait géré par une commande cron
        $this->addFlash('info', 'Fonctionnalité de génération automatique des factures.');
        return $this->redirectToRoute('app_admin_facture_index');
    }
}
