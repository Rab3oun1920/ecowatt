<?php

namespace App\Controller\Frontend;

use App\Entity\Alerte;
use App\Entity\Client;
use App\Repository\AlerteRepository;
use App\Service\AlerteService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/alerte')]
#[IsGranted('ROLE_USER')]
class AlerteController extends AbstractController
{
    #[Route('/', name: 'app_alerte_index')]
    public function index(Request $request, AlerteRepository $alerteRepo): Response
    {
        /** @var Client $user */
        $user = $this->getUser();

        $niveau = $request->query->get('niveau');
        $lue = $request->query->get('lue');

        if ($niveau) {
            $alertes = $alerteRepo->findByNiveau($niveau);
            $alertes = array_filter($alertes, fn($a) => $a->getClient()->getId() === $user->getId());
        } elseif ($lue === '0') {
            $alertes = $alerteRepo->findNonLues($user->getId());
        } else {
            $alertes = $user->getAlertes()->toArray();
        }

        return $this->render('alerte/index.html.twig', [
            'alertes' => $alertes,
        ]);
    }

    #[Route('/marquer-lue/{id}', name: 'app_alerte_marquer_lue', methods: ['POST'])]
    public function marquerLue(Request $request, Alerte $alerte, AlerteService $alerteService): Response
    {
        if ($this->isCsrfTokenValid('marquer_lue'.$alerte->getId(), $request->request->get('_token'))) {
            $alerteService->marquerLue($alerte);
            $this->addFlash('success', 'Alerte marquée comme lue.');
        }

        return $this->redirectToRoute('app_alerte_index');
    }
}
