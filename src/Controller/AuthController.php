<?php
namespace App\Controller;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AuthController extends AbstractController
{
    #[Route('/api/register', name: 'api_register', methods: ['POST'])]
    public function register(Request $request, UserPasswordHasherInterface $hasher, EntityManagerInterface $em): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (!$data || !isset($data['email']) || !isset($data['password'])) {
            return new JsonResponse(['error' => 'Email et mot de passe obligatoires'], 400);
        }

        $user = new User();
        $user->setEmail($data['email']);
        // On hache le mot de passe pour la sécurité
        $user->setPassword($hasher->hashPassword($user, $data['password']));
        $user->setPseudoMinecraft($data['pseudoMinecraft'] ?? 'Citoyen');
        $user->setCredits(0);
        $user->setDateInscription(new \DateTimeImmutable());

        $em->persist($user);
        $em->flush();

        return new JsonResponse(['message' => 'Citoyen Minecraft créé avec succès !'], 201);
    }
}