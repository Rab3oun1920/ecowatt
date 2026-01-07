<?php

namespace App\Controller\Admin;

use App\Entity\Client;
use App\Repository\ClientRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/client')]
#[IsGranted('ROLE_ADMIN')]
class AdminClientController extends AbstractController
{
    #[Route('/', name: 'app_admin_client_index')]
    public function index(Request $request, ClientRepository $clientRepo): Response
    {
        $search = $request->query->get('search');

        if ($search) {
            $clients = $clientRepo->search($search);
        } else {
            $clients = $clientRepo->findAll();
        }

        return $this->render('admin/client/index.html.twig', [
            'clients' => $clients,
        ]);
    }

    #[Route('/show/{id}', name: 'app_admin_client_show')]
    public function show(Client $client): Response
    {
        return $this->render('admin/client/show.html.twig', [
            'client' => $client,
        ]);
    }

    #[Route('/toggle-active/{id}', name: 'app_admin_client_toggle', methods: ['POST'])]
    public function toggleActive(Request $request, Client $client, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('toggle'.$client->getId(), $request->request->get('_token'))) {
            $client->setIsConnected(!$client->isConnected());
            $em->flush();
            $this->addFlash('success', 'Statut du client modifié.');
        }

        return $this->redirectToRoute('app_admin_client_index');
    }

    #[Route('/delete/{id}', name: 'app_admin_client_delete', methods: ['POST'])]
    public function delete(Request $request, Client $client, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete'.$client->getId(), $request->request->get('_token'))) {
            $em->remove($client);
            $em->flush();
            $this->addFlash('success', 'Client supprimé.');
        }

        return $this->redirectToRoute('app_admin_client_index');
    }
}
