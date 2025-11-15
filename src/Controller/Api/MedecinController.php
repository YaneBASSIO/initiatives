<?php

namespace App\Controller\Api;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class MedecinController extends AbstractController
{
    #[Route('/api/medecin', name: 'app_api_medecin')]
    public function index(): Response
    {
        return $this->render('api/medecin/index.html.twig', [
            'controller_name' => 'MedecinController',
        ]);
    }
}
