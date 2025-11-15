<?php

namespace App\Controller\Api;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

final class StrategieTransfertController extends AbstractController
{
    #[Route('/api/strategie/transfert', name: 'app_api_strategie_transfert')]
    public function index(): JsonResponse
    {
        return $this->json([
            'message' => 'Welcome to your new controller!',
            'path' => 'src/Controller/Api/StrategieTransfertController.php',
        ]);
    }
}
