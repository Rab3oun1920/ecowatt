<?php

namespace App\Controller\Frontend;

use App\Entity\Appareil;
use App\Entity\Client;
use App\Form\AppareilType;
use App\Repository\AppareilRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/appareil')]
#[IsGranted('ROLE_USER')]
class AppareilController extends AbstractController
{
    #[Route('/', name: 'app_appareil_index')]
    public function index(AppareilRepository $appareilRepo): Response
    {
        /** @var Client $user */
        $user = $this->getUser();
        $appareils = $appareilRepo->findByClient($user->getId());

        $stats = [
            'total' => count($appareils),
            'allumes' => $appareilRepo->countByClientAndStatut($user->getId(), 'allume'),
            'eteints' => $appareilRepo->countByClientAndStatut($user->getId(), 'eteint'),
            'veille' => $appareilRepo->countByClientAndStatut($user->getId(), 'veille'),
        ];

        $appareilsParLocalisation = [];
        foreach ($appareils as $appareil) {
            $loc = $appareil->getLocalisation() ?? 'Non défini';
            $appareilsParLocalisation[$loc][] = $appareil;
        }

        return $this->render('appareil/index.html.twig', [
            'appareils' => $appareils,
            'stats' => $stats,
            'appareilsParLocalisation' => $appareilsParLocalisation,
        ]);
    }

    #[Route('/show/{id}', name: 'app_appareil_show')]
    public function show(Appareil $appareil): Response
    {
        return $this->render('appareil/show.html.twig', [
            'appareil' => $appareil,
        ]);
    }

    #[Route('/new', name: 'app_appareil_new')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $appareil = new Appareil();
        $form = $this->createForm(AppareilType::class, $appareil);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($appareil);
            $em->flush();
            $this->addFlash('success', 'L\'appareil a été ajouté avec succès.');
            return $this->redirectToRoute('app_appareil_index');
        }

        return $this->render('appareil/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/edit/{id}', name: 'app_appareil_edit')]
    public function edit(Request $request, Appareil $appareil, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(AppareilType::class, $appareil);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $this->addFlash('success', 'L\'appareil a été modifié avec succès.');
            return $this->redirectToRoute('app_appareil_index');
        }

        return $this->render('appareil/edit.html.twig', [
            'form' => $form->createView(),
            'appareil' => $appareil,
        ]);
    }

    #[Route('/delete/{id}', name: 'app_appareil_delete', methods: ['POST'])]
    public function delete(Request $request, Appareil $appareil, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete'.$appareil->getId(), $request->request->get('_token'))) {
            $em->remove($appareil);
            $em->flush();
            $this->addFlash('success', 'L\'appareil a été supprimé avec succès.');
        }

        return $this->redirectToRoute('app_appareil_index');
    }

    #[Route('/toggle/{id}', name: 'app_appareil_toggle', methods: ['POST'])]
    public function toggle(Request $request, Appareil $appareil, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('toggle'.$appareil->getId(), $request->request->get('_token'))) {
            $newStatut = $appareil->getStatut() === 'allume' ? 'eteint' : 'allume';
            $appareil->setStatut($newStatut);
            $em->flush();
            $this->addFlash('success', 'Le statut de l\'appareil a été modifié.');
        }

        return $this->redirectToRoute('app_appareil_index');
    }
}
