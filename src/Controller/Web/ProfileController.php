<?php

namespace App\Controller\Web;

use App\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ProfileController extends AbstractController
{
    #[Route('/profile', name: 'profile', methods: ['GET'])]
    public function index(): Response
    {
        $user = $this->getUser();
        if ($user && $this->isGranted('ROLE_ADMIN')) {
            return $this->render('admin/profile/index.html.twig');
        }

        return $this->render('moderator/profile/index.html.twig');
    }
}
