<?php
namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

class MarketController extends AbstractController
{
    #[Route('/api/shop', name: 'api_shop', methods: ['GET'])]
    public function list(): JsonResponse
    {
        return new JsonResponse([
            ['nom' => 'Pioche en Diamant', 'prix' => 500, 'rarete' => 'Rare'],
            ['nom' => 'Pain Béni', 'prix' => 50, 'rarete' => 'Commun'],
            ['nom' => 'Épée Cubic', 'prix' => 2000, 'rarete' => 'Légendaire'],
        ]);
    }
}