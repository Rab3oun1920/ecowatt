<?php

namespace App\Controller\Frontend;

use App\Entity\Client;
use App\Entity\Facture;
use App\Form\PaiementType;
use App\Repository\FactureRepository;
use App\Service\PaiementService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/facture')]
#[IsGranted('ROLE_USER')]
class FactureController extends AbstractController
{
    #[Route('/', name: 'app_facture_index')]
    public function index(FactureRepository $factureRepo): Response
    {
        /** @var Client $user */
        $user = $this->getUser();
        $factures = $factureRepo->findByClient($user->getId());

        return $this->render('facture/index.html.twig', [
            'factures' => $factures,
        ]);
    }

    #[Route('/show/{id}', name: 'app_facture_show')]
    public function show(Facture $facture): Response
    {
        return $this->render('facture/show.html.twig', [
            'facture' => $facture,
        ]);
    }

    #[Route('/pay/{id}', name: 'app_facture_pay')]
    public function pay(Request $request, Facture $facture, PaiementService $paiementService): Response
    {
        $form = $this->createForm(PaiementType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $moyenPaiement = $form->get('moyenPaiement')->getData();

            $paiement = $paiementService->traiterPaiement($facture, $moyenPaiement);

            if ($paiement->getStatutPaiement() === 'valide') {
                $this->addFlash('success', 'Paiement effectué avec succès.');
                return $this->redirectToRoute('app_facture_show', ['id' => $facture->getId()]);
            } else {
                $this->addFlash('error', 'Le paiement a échoué. Veuillez réessayer.');
            }
        }

        return $this->render('facture/pay.html.twig', [
            'facture' => $facture,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/download/{id}', name: 'app_facture_download')]
    public function download(Facture $facture): Response
    {
        // Simuler le téléchargement
        $this->addFlash('info', 'Téléchargement du PDF de la facture ' . $facture->getPeriode());
        return $this->redirectToRoute('app_facture_show', ['id' => $facture->getId()]);
    }
}
