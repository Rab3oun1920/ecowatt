<?php

namespace App\Controller\Frontend;

use App\Entity\Client;
use App\Entity\Lieu;
use App\Form\LieuType;
use App\Repository\LieuRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/lieu')]
#[IsGranted('ROLE_USER')]
class LieuController extends AbstractController
{
    #[Route('/', name: 'app_lieu_index')]
    public function index(LieuRepository $lieuRepo): Response
    {
        /** @var Client $user */
        $user = $this->getUser();
        $lieux = $lieuRepo->findByClient($user->getId());

        return $this->render('lieu/index.html.twig', [
            'lieux' => $lieux,
        ]);
    }

    #[Route('/show/{id}', name: 'app_lieu_show')]
    public function show(Lieu $lieu): Response
    {
        $this->denyAccessUnlessGranted('view', $lieu);

        return $this->render('lieu/show.html.twig', [
            'lieu' => $lieu,
        ]);
    }

    #[Route('/new', name: 'app_lieu_new')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        /** @var Client $user */
        $user = $this->getUser();

        $lieu = new Lieu();
        $lieu->setClient($user);

        $form = $this->createForm(LieuType::class, $lieu);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($lieu);
            $em->flush();

            $this->addFlash('success', 'Le lieu a été ajouté avec succès.');
            return $this->redirectToRoute('app_lieu_index');
        }

        return $this->render('lieu/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/edit/{id}', name: 'app_lieu_edit')]
    public function edit(Request $request, Lieu $lieu, EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted('edit', $lieu);

        $form = $this->createForm(LieuType::class, $lieu);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Le lieu a été modifié avec succès.');
            return $this->redirectToRoute('app_lieu_index');
        }

        return $this->render('lieu/edit.html.twig', [
            'form' => $form->createView(),
            'lieu' => $lieu,
        ]);
    }

    #[Route('/delete/{id}', name: 'app_lieu_delete', methods: ['POST'])]
    public function delete(Request $request, Lieu $lieu, EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted('delete', $lieu);

        if ($this->isCsrfTokenValid('delete'.$lieu->getId(), $request->request->get('_token'))) {
            $em->remove($lieu);
            $em->flush();
            $this->addFlash('success', 'Le lieu a été supprimé avec succès.');
        }

        return $this->redirectToRoute('app_lieu_index');
    }
}
