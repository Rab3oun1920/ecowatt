<?php

namespace App\Controller\Admin;

use App\Repository\LieuRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/lieu')]
#[IsGranted('ROLE_ADMIN')]
class AdminLieuController extends AbstractController
{
    #[Route('/', name: 'app_admin_lieu_index')]
    public function index(LieuRepository $lieuRepo): Response
    {
        return $this->render('admin/lieu/index.html.twig', [
            'lieux' => $lieuRepo->findAll(),
        ]);
    }
}
