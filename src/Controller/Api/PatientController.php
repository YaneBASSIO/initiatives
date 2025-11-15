<?php

namespace App\Controller\Api;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class PatientController extends AbstractController
{
    #[Route('/api/patient', name: 'app_api_patient')]
    public function index(): Response
    {
        return $this->render('api/patient/index.html.twig', [
            'controller_name' => 'PatientController',
        ]);
    }
}
