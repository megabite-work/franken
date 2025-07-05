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
        return $this->render('admin/profile/index.html.twig');
    }
}
