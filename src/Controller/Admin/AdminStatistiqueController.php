<?php

namespace App\Controller\Admin;

use App\Entity\Statistique;
use App\Repository\StatistiqueRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/statistique')]
#[IsGranted('ROLE_ADMIN')]
class AdminStatistiqueController extends AbstractController
{
    #[Route('/', name: 'app_admin_statistique_index')]
    public function index(StatistiqueRepository $statRepo): Response
    {
        return $this->render('admin/statistique/index.html.twig', [
            'statistiques' => $statRepo->findAll(),
        ]);
    }

    #[Route('/delete/{id}', name: 'app_admin_statistique_delete', methods: ['POST'])]
    public function delete(Request $request, Statistique $statistique, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete'.$statistique->getId(), $request->request->get('_token'))) {
            $em->remove($statistique);
            $em->flush();
            $this->addFlash('success', 'Statistique supprimée.');
        }

        return $this->redirectToRoute('app_admin_statistique_index');
    }
}
