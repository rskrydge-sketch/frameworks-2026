<?php

namespace App\Controller\Auth;

use App\Service\Auth\AuthService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api')]
final class RegistrationController extends AbstractController
{

    /**
     * @var AuthService
     */
    private AuthService $authService;

    /**
     * @param AuthService $authService
     */
    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    #[Route('/registration', name: 'app_registration', methods: [Request::METHOD_POST])]
    public function registration(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        $user = $this->authService->registration($data);

        return $this->json(["message" => "Successful registration."]);
    }

}
